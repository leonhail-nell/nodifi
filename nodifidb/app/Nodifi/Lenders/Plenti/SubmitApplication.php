<?php

namespace App\Nodifi\Lenders\Plenti;

use App\Http\Helpers\DataHelpers;
use App\Nodifi\Lenders\BaseApi;
use App\Nodifi\Lenders\Contracts\SubmitsApplications;
use App\Nodifi\Lenders\Credentials\Credentials;
use App\Nodifi\Lenders\Traits\Plenti;
use Exception;
use Illuminate\Support\Arr;

class SubmitApplication extends BaseApi implements SubmitsApplications
{
    use Plenti;

    public string $endpoint = 'lenderApplication';

    private $request;
    private $param = '?version=v2';
    private string $termGroup = 'plenti-asset-submission';

    protected function runLender()
    {
        try {
            $this->setPayload();

            $this->setRequest();

            $endpoint = ($this->loanType == 'personal') ? $this->endpoint : $this->endpoint.$this->param;

            $response = $this->post($this->request, $endpoint);

            $response = json_decode($response, true);

            $this->saveResponse($response, data_get($response, 'Id'));
        } catch (Exception $exception) {
            $this->failed(DataHelpers::makePrettyException($exception), $exception);
        }
    }

    protected function setRequest()
    {
        /** @var \App\Nodifi\Lenders\Credentials\Plenti\Plenti $credentials */
        $credentials = Credentials::forApplication($this->application);

        $this->request = [
            'headers' => [
                'Content-Type' => 'application/json',
                'experience' => $credentials->experience(),
                'partnerId' => $credentials->partnerId,

                // pre merge: 'experience' => $this->loanType == 'personal' ? 'PersonalLoanBroker' : 'Standard',
                // pre merge: 'partnerId' => config('services.plenti.partner-'.$this->loanType.'-id'), ],
            ],
            'body' => json_encode($this->payload),
        ];
    }

    protected function setPayload()
    {

        // * Personal Data -------------------------------------
        $application = $this->application;

        $loan = $application->loan;

        $people = $application->people;
        $person = $application->getPrimaryPerson();

        //* Quote -------------------------------------
        $quote = $application->quote;

        // * Spouse Income -------------------------------------
        $spouse = $this->getNonBorrowerSpouse($people);

        if (! is_null($spouse)) {
            $spouseIncomes = $spouse->incomes;
        }

        // * Financial Objects -------------------------------------
        $occupancies = $person->occupancies;
        $purchase = $application->purchases->first();
        $incomes = $person->incomes;
        $expenses = $person->expenses;
        $assets = $person->assets;
        $liabilities = $person->liabilities;

        // * Calculate Variables -------------------------------------
        $address = $this->getCurrentAddressOccupancy($occupancies);
        $income = $this->getCurrentIncome($incomes);

        $employmentStartDate = (! empty($income->start_date)) ? date('Y-m-d\TH:i:s', strtotime($income->start_date)) : null;

        $secondaryIncomes = $incomes->where('income_situation', 'Secondary');

        $currentOccupanyStatus = data_get($address['Current Occupancy'], 'residential_situation');
        $ownershipStatus = data_get($this->enums, "ownership_status.{$currentOccupanyStatus}");

        // * Array Map -------------------------------------

        $secIncomesArr = $this->getSecondaryIncomes($secondaryIncomes, $this->enums);
        $employmentArr = $this->mapEmployment($income, $person, $this->enums);

        $debtsArr = $this->mapDebts($liabilities, $this->enums, $this->loanType);

        $broker = $application->owner;

        $bsbNumber = ($this->isLocal) ? '085436' : data_get($loan, 'bank_bsb_number');

        $personalLoanReason = data_get($loan, 'personal_loan_reason');

        $this->payload = [

            'Type' => 2,
            'DefinitionName' => $this->loanType == 'personal' ? 'personalLoanBrokerApplication' : 'wholesaleApplication',
            'Action' => 'RateEstimateCompleted',
            'Application' => [
                'applicant' => [
                    'firstName' => $person->first_name,
                    'middleName' => $this->isLocal ? 'FFFPPPFFFPFP RSONE' : $person->middle_name,
                    'lastName' => $person->last_name,
                    'dateOfBirth' => [
                        'isoString' => date('Y-m-d\TH:i:s', strtotime($person->date_of_birth)),
                    ],
                    'maritalStatus' => $this->enums['marital_status'][$person->marital_status],
                    'residency' => $person->lender_plenti_residency ?? null,
                ],
                'contact' => [
                    'mobileNumber' => $person->mobile_phone,
                    'email' => $person->email,
                ],
                'finances' => [
                    'employment' => $employmentArr['type'] ?? null,
                    'income' => (int) $this->grossAnnualIncomeMapping($application),
                    'numberOfDependants' => $this->mapNumberOfDependants($person->number_of_dependants) ?? 0,
                ],
                'address' => $this->formatAddress($address),
                'expenses' => $this->getExpenses($application),
                'housing' => [
                    'ownershipStatus' => $ownershipStatus ?? null,
                    'propertyValue' => $this->mapPropertyValue($assets, $ownershipStatus) ?? 0,
                    'monthlyMortgage' => $this->mapMonthlyMortgage($expenses, $ownershipStatus) ?? 0,
                    'mortgageBalance' => $this->mapMortgageBalance($liabilities, $ownershipStatus) ?? 0,
                    'monthlyRent' => $this->mapMonthlyRent($expenses, $ownershipStatus) ?? 0,
                ],
                'income' => [
                    'hasYTDDetail' => true,
                    'employmentStartDate' => $employmentStartDate,
                    'netIncome' => (int) $this->netMonthlyAmountMapping($application),
                    'netIncomeFrequency' => 'Monthly',
                    'spouseNetIncome' => (! blank($spouse)) ? (int) $this->netMonthlyAmountMapping($application) : 0,
                    'spouseNetIncomeFrequency' => 'Monthly',
                    'hasOtherIncome' => $secIncomesArr != null ? true : false,
                    'other' => $secIncomesArr ?? [],
                ],
                'employment' => [
                    $employmentArr,
                ],
                'bank' => [
                    'accountNumber' => $this->isLocal ? '263692563' : data_get($loan, 'bank_account_number'),
                    'bsb' => $this->mapBsbNumber($bsbNumber, $this->loanType),
                ],
                'broker' => [
                    'brokerEmail' => $this->setBrokerEmail($broker),
                    'brokerageAmount' => data_get($loan, 'requested_broker_fee') ?? 0,
                    'rateDiscount' => $this->getDiscountRate(data_get($loan, 'customer_discount_rate') ?? 0),
                ],
                'debts' => array_values($debtsArr),
                'loan' => $this->getLoan($application, $this->loanType, $this->enums),
                'borrowerMetaInfo' => [
                    'sourceFromApi' => true,
                ],
            ],
        ];

        $termSlugs = data_get($this->enums, "terms.{$this->loanType}");

        $termsAndConditions = $this->commit($application, $this->termGroup, Arr::except($termSlugs, 'balloonPaymentConsentConfirmation'));

        //* Require the following attributes if quoted_balloon is greater than 0

        $balloonPayment = data_get($loan, 'quoted_balloon');

        if (! empty($balloonPayment) && $this->loanType == 'asset') {
            $termsAndConditions = array_merge(
                $termsAndConditions,
                $this->commit(
                    $application,
                    $this->termGroup,
                    Arr::only($termSlugs, 'balloonPaymentConsentConfirmation')
                )
            );

            $baloonPayment = [
                'enableBalloonPayment' => ! empty($balloonPayment),
                'balloonPaymentAmount' => (int) $balloonPayment ?? 0,
                'balloonPaymentPercentage' => $this->getBalloonPaymentPercentage(
                    $balloonPayment,
                    data_get($loan, 'requested_required_loan_amount'),
                    $this->mapTermInMonths(data_get($loan, 'quoted_term_months'))
                ),
                'customerReason' => $loan->lender_plenti_customer_reason ?? null,
                'customerReasonExplanation' => $loan->lender_plenti_customer_reason_explanation ?? null,
                'customerPaidMethodWhenLoanDue' => $loan->lender_plenti_customer_paid_method_when_loan_due ?? null,
            ];

            $this->payload['Application']['balloonPayment'] = $baloonPayment;
        }

        data_fill($this->payload, 'Application.termsAndConditions', $termsAndConditions);
    }

    private function setBrokerEmail($broker)
    {
        if($this->isLocal){

            return 'carol.he+positivelending2@plenti.com.au' ;

        }else{

            return $this->application->target->isAssister() ? 'daniel.adams@positivelendingsolutions.com.au' : $broker->email;

        }
    }

    private function sampleResponse()
    {
        return [
                'Id' => '2306e8d8-792e-42fe-b24d-cb346415e42a',
                'Errors' => [],
                'IsCompleted' => false,
                'Type' => 0,
                '_links' =>  [
                    0 =>  [
                    'Rel' => '',
                    'Href' => '/application/2306e8d8-792e-42fe-b24d-cb346415e42a',
                    ],
                ],
            ];
    }
}
