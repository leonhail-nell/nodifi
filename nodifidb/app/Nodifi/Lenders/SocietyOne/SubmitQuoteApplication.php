<?php

namespace App\Nodifi\Lenders\SocietyOne;

use App\Http\Helpers\LenderHelpers;
use App\Nodifi\Lenders\BaseApi;
use App\Nodifi\Lenders\Traits\SocietyOne;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

//* This class is a pre-requisite of SocietyOne/SubmitApplication class

class SubmitQuoteApplication extends BaseApi
{
    use SocietyOne;

    private $request;
    private $endpoint = 'get-quote';
    private $payload;

    const TERM_GROUP_SLUG = 'society-pl-submission';

    protected function runLender()
    {
        $this->setPayload();

        $this->setRequest();

        $response = $this->post($this->request, $this->endpoint);

        if (is_array($response)) {
            abort('400', $response['message']);
        }

        $response = json_decode($response, true);

        // $this->saveReferenceId($response['quoteRequest']['applicationId'] ?? null);

        return $response;

    }

    protected function setRequest()
    {
        $this->request = [
            'headers' => [
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
                'x-aggregator-id' => config('services.society-one.aggregator-id'),
                'x-broker-id' => config('services.society-one.broker-id'),
                'x-api-key' => config('services.society-one.api-key'),
            ],
            'body' => json_encode($this->payload),
        ];
    }

    protected function setPayload()
    {
        $application = $this->application;
        $loan = $application->loan;
        $person = $application->getPrimaryPerson();

        // * Terms and Conditions -------------------------------------

        $terms = LenderHelpers::getTermsPerLender(self::TERM_GROUP_SLUG);
        $commitments = $application->commitments;
        $commitedTerms = LenderHelpers::getCommitedTermPerLender($commitments, $terms);

        // * Financial Objects -------------------------------------

        $occupancies = $person->occupancies;
        $incomes = $person->incomes;
        $income = $this->getCurrentIncome($incomes);
        $address = $this->getCurrentAddressOccupancy($occupancies);

        //* hardcoded some values to skip the credit check

        $this->payload = [

            'loan' => [
                'amount' => (int) $loan->lead_loan_amount,
                'purpose' => $this->enums['purpose'][$loan->personal_loan_reason] ?? null,
                'term' => $this->mapTerms($loan->quoted_term_months),
                'repaymentFrequency' => $loan->requested_payment_frequency ?? 'Monthly',
                'brokerServiceFee' => (int) $loan->requested_broker_fee, //* max is $990, FE should add validation to this before allowing the user to submit app
            ],
            'applicant' => [
                'firstName' => $this->isLocal ? 'Frank' : $person->first_name,
                'lastName' => $this->isLocal ? 'Thorn' : $person->last_name,
                'dateOfBirth' => $this->isLocal ? '11/10/1983' :  $person->date_of_birth->format('d/m/Y') ?? null,
                'driverLicenseNumber' => $this->isLocal ? '4444DL' : $person->drivers_licence_number,
                'email' => $person->email,
                'mobileNumber' => $person->mobile_phone,
                'visaStatus' => $this->getVisaStatus($person),
                'relationshipStatus' => $person->marital_status,
                'dependants' => "".$person->number_of_dependants."" ?? "0",
            ],
            'currentAddress' => [
                'unitNumber' => null,
                'streetNumber' => $this->isLocal ?  '18' : $address['Current Address']->street_number,
                'streetName' => $this->isLocal ?  'Henty' : $address['Current Address']->street_name,
                'streetType' => $this->isLocal ?  'Pl' : $address['Current Address']->street_type,
                'city' => $this->isLocal ?  'Bonnyrigg' : $address['Current Address']->suburb,
                'state' => $this->isLocal ?  'NSW' : $this->enums['state'][$address['Current Address']->state] ?? $address['Current Address']->state,
                'postCode' => $this->isLocal ?  '2177' : $address['Current Address']->postcode,
                'residenceType' => $this->enums['residence_type'][$address['Current Occupancy']->residential_situation],
                'timeAtAddressMonths' => (int) $this->getNumberOfStay($address['Current Occupancy']->start_date, Carbon::now()->format('Y-m-d'), 'm') ?? 0,
                'timeAtAddressYears' => (int) $this->getNumberOfStay($address['Current Occupancy']->start_date, Carbon::now()->format('Y-m-d'), 'y') ?? 0 ,
            ],
            'employment' => [
                'occupation' => $income->lender_society_one_occupation ?? null,
                'employmentType' => $this->enums['income_type'][$income->employment_job_status],
                'currentEmploymentTimeYears' => (int) $this->getNumberOfStay($income->start_date, Carbon::now()->format('Y-m-d'), 'y') ?? 0,
                'currentEmploymentTimeMonths' => (int) $this->getNumberOfStay($income->start_date, Carbon::now()->format('Y-m-d'), 'm') ?? 0,
            ],
            'termsAndConditions' => [
                'privacyDisclosureStatement' => LenderHelpers::getCommitment($commitedTerms, 'society-privacy-disclosure-001'),
                'electronicCommunicationConsent' => LenderHelpers::getCommitment($commitedTerms, 'society-privacy-disclosure-001'),
                'creditCheckConsent' => LenderHelpers::getCommitment($commitedTerms, 'society-credit-check-001')
            ]
        ];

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
                'timeAtAddressMonths' => (int) $this->getNumberOfStay($address['Previous Occupancy']->start_date, Carbon::now()->format('Y-m-d'), 'm'),
                'timeAtAddressYears' => (int) $this->getNumberOfStay($address['Previous Occupancy']->start_date, $address['Current Occupancy']->start_date, 'y')
            ];

            $this->payload['previousAddress'] = $previousAddress;
            
        }
        
    }

    private function sampleResponse()
    {
        return [
            "quoteRequest"=> [
                "applicationId"=> "db92f9de-c9f3-42c4-bd27-dc292a5eebe7",
                "createdAt"=> "2022-02-16T00=>18=>54.526Z",
                "amount"=> 45000,
                "term"=> 3,
                "repaymentFrequency"=> "Monthly",
                "brokerServiceFee"=> 1000
            ],
            "quotes"=> [
                [
                    "loanType"=> "Unsecured",
                    "repaymentAmount"=> 1542.81,
                    "interestRate"=> 11.49,
                    "totalLoanAmount"=> 46595,
                    "establishmentFee"=> 595
                ],
                [
                    "loanType"=> "Secured",
                    "repaymentAmount"=> 1520.18,
                    "interestRate"=> 10.49,
                    "totalLoanAmount"=> 46595,
                    "establishmentFee"=> 595,
                    "minSecurityValue"=> 5000
                ]
            ],
            "statusCode"=> 200
        ];
    }
}
