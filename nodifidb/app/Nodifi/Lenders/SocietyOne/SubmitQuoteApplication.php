<?php

namespace App\Nodifi\Lenders\SocietyOne;

use App\Http\Helpers\DataHelpers;
use App\Nodifi\Lenders\BaseApi;
use App\Nodifi\Lenders\Credentials\Credentials;
use App\Nodifi\Lenders\Traits\SocietyOne;
use Carbon\Carbon;
use Exception;

//* This class is a pre-requisite of SocietyOne/SubmitApplication class

class SubmitQuoteApplication extends BaseApi
{
    use SocietyOne;

    private $request;
    public string $endpoint = 'get-quote';
    private string $termGroup = 'society-pl-submission';

    protected function runLender()
    {
        try {
           
            $this->setPayload();
            
            $this->setRequest();

            $response = $this->post($this->request, $this->endpoint);

            return json_decode($response, true);
            
        } catch (Exception $exception) {
            
            $this->failed(DataHelpers::makePrettyException($exception));

        }

    }

    protected function setRequest()
    {
        /** @var \App\Nodifi\Lenders\Credentials\SocietyOne\Personal $credentials */
        $credentials = Credentials::forApplication($this->application);

        $this->request = [
            'headers' => [
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
                'x-aggregator-id' => $credentials->aggregatorId,
                'x-broker-id' => $credentials->brokerId,
                'x-api-key' => $credentials->apiKey,
            ],
            'body' => json_encode($this->payload),
        ];
    }

    protected function setPayload()
    {
        $application = $this->application;
        $loan = $application->loan;
        $person = $application->getPrimaryPerson();

        // * Financial Objects -------------------------------------

        $occupancies = $person->occupancies;
        $incomes = $person->incomes;
        $income = $this->getCurrentIncome($incomes);
        $address = $this->getCurrentAddressOccupancy($occupancies);
        $employmentJobStatus = $this->employmentJobStatusMapping($person, data_get($income, 'employment_job_status'));

        //* hardcoded some values to skip the credit check

        $this->payload = [

            'loan' => [
                'amount' => (int) $loan->requested_required_loan_amount,
                'purpose' => $this->enums['purpose'][$loan->personal_loan_reason] ?? null,
                'term' => $this->mapTerms(data_get($loan, 'quoted_term_months')),
                'repaymentFrequency' => $loan->requested_payment_frequency ?? 'Monthly',
                'brokerServiceFee' => (int) $loan->requested_broker_fee, //* max is $990, FE should add validation to this before allowing the user to submit app
            ],
            'applicant' => [
                'firstName' => $this->isLocal ? 'Frank' : $person->first_name,
                'lastName' => $this->isLocal ? 'Thorn' : $person->last_name,
                'dateOfBirth' => $this->isLocal ? '11/10/1983' : $person->date_of_birth->format('d/m/Y') ?? null,
                'driverLicenseNumber' => $this->isLocal ? '4444DL' : $person->drivers_licence_number,
                'email' => $person->email,
                'mobileNumber' => $person->mobile_phone,
                'visaStatus' => $this->getVisaStatus($person),
                'relationshipStatus' => $person->marital_status,
                'dependants' => (string) $person->number_of_dependants ?? '0',
            ],
            'currentAddress' => [
                'unitNumber' => null,
                'streetNumber' => $this->isLocal ? '18' : $address['Current Address']->street_number,
                'streetName' => $this->isLocal ? 'Henty' : $address['Current Address']->street_name,
                'streetType' => $this->isLocal ? 'Pl' : $address['Current Address']->street_type,
                'city' => $this->isLocal ? 'Bonnyrigg' : $address['Current Address']->suburb,
                'state' => $this->isLocal ? 'NSW' : $this->enums['state'][$address['Current Address']->state] ?? $address['Current Address']->state,
                'postCode' => $this->isLocal ? '2177' : $address['Current Address']->postcode,
                'residenceType' => $this->enums['residence_type'][$address['Current Occupancy']->residential_situation],
                'timeAtAddressMonths' => (int) $this->getNumberOfStay($address['Current Occupancy']->start_date, Carbon::now(), 'm') ?? 0,
                'timeAtAddressYears' => (int) $this->getNumberOfStay($address['Current Occupancy']->start_date, Carbon::now(), 'y') ?? 0,
            ],
            'employment' => [
                'occupation' => $income->lender_society_one_occupation ?? null,
                'employmentType' => data_get($this->enums, "income_type.{$employmentJobStatus}"),
                'currentEmploymentTimeYears' => (int) $this->getNumberOfStay($income->start_date, Carbon::now(), 'y') ?? 0,
                'currentEmploymentTimeMonths' => (int) $this->getNumberOfStay($income->start_date, Carbon::now(), 'm') ?? 0,
            ],
        ];
        
        data_fill(
            $this->payload, 
            'termsAndConditions',
            $this->commit(
                $application,
                $this->termGroup,
                data_get($this->enums, "terms.{$this->loanType}")
            )
        );

        if (isset($address['Previous Address'])) {
            $previousAddress = [

                'unitNumber' => null,
                'streetNumber' => $address['Previous Address']->street_number,
                'streetName' => $address['Previous Address']->street_name,
                'streetType' => $address['Previous Address']->street_type,
                'city' => $address['Previous Address']->suburb,
                'state' => $this->enums['state'][$address['Previous Address']->state] ?? $address['Previous Address']->state,
                'postCode' => $address['Previous Address']->postcode,
                'residenceType' => $this->enums['residence_type'][$address['Previous Occupancy']->residential_situation],
                'timeAtAddressMonths' => (int) $this->getNumberOfStay($address['Previous Occupancy']->start_date, Carbon::now(), 'm'),
                'timeAtAddressYears' => (int) $this->getNumberOfStay($address['Previous Occupancy']->start_date, $address['Current Occupancy']->start_date, 'y'),
            ];

            $this->payload['previousAddress'] = $previousAddress;
        }
    }

    private function sampleResponse()
    {
        return [
            'quoteRequest'=> [
                'applicationId'=> 'db92f9de-c9f3-42c4-bd27-dc292a5eebe7',
                'createdAt'=> '2022-02-16T00=>18=>54.526Z',
                'amount'=> 45000,
                'term'=> 3,
                'repaymentFrequency'=> 'Monthly',
                'brokerServiceFee'=> 1000,
            ],
            'quotes'=> [
                [
                    'loanType'=> 'Unsecured',
                    'repaymentAmount'=> 1542.81,
                    'interestRate'=> 11.49,
                    'totalLoanAmount'=> 46595,
                    'establishmentFee'=> 595,
                ],
                [
                    'loanType'=> 'Secured',
                    'repaymentAmount'=> 1520.18,
                    'interestRate'=> 10.49,
                    'totalLoanAmount'=> 46595,
                    'establishmentFee'=> 595,
                    'minSecurityValue'=> 5000,
                ],
            ],
            'statusCode'=> 200,
        ];
    }
}
