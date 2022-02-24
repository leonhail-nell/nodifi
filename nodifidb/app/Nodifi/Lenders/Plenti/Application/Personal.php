<?php

namespace App\Nodifi\Lenders\Plenti\Application;

use App\Http\Helpers\LenderHelpers;
use App\Nodifi\Lenders\Plenti\BaseApi;
use App\Nodifi\Lenders\Traits\Plenti;
use Illuminate\Support\Facades\Log;

class Personal extends BaseApi
{
    //* Reference: https://api.ratesetter.com.au/integrationguide/personalLoan

    use Plenti;

    const LENDER_NAME = 'api-personal-plenti';  //* I dont want this here, please get this from service request

    const TERM_GROUP_SLUG = 'plenti-asset-submission';

    private $endpoint = 'lenderApplication';

    private $request;
    private $param;
    private $payload;

    protected function runLender()
    {
        $this->setPayload();

        $this->setRequest();

        $response = $this->post($this->request, $this->endpoint);

        if (is_array($response)) {
            abort('400', $response['message']);
        }

        $response = json_decode($response, true);

        $this->saveReferenceId($response['Id'] ?? null, self::LENDER_NAME);

    }

    protected function setRequest()
    {
        $this->request = [
            'headers' => ['Content-Type' => 'application/json',
                        'experience' => 'Personal',
                        'partnerId' => config('services.plenti.partner-personal-id')],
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

        // * Terms and Conditions -------------------------------------

        $terms = LenderHelpers::getTermsPerLender(self::TERM_GROUP_SLUG);
        $commitments = $application->commitments;
        $commitedTerms = LenderHelpers::getCommitedTermPerLender($commitments, $terms);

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

        [$totalExpenses, $otherExpenses, $expense] = $this->sumLivingExpenses($expenses);

        $employmentStartDate = (! empty($income->start_date)) ? date('Y-m-d\TH:i:s', strtotime($income->start_date)) : null;

        $secondaryIncomes = $incomes->where('income_situation', 'Secondary');

        $ownershipStatus = $this->mapOwnershipStatusFullapp($assets, $address['Current Occupancy']);

        // * Array Map -------------------------------------

        $secIncomesArr = $this->getSecondaryIncomes($secondaryIncomes, $this->enums);
        $employmentArr = $this->mapEmployment($income, $this->enums);
        $debtsArr = $this->mapDebts($liabilities, $this->enums);

        $isLocal = config('app.env') != 'production' ? true : false;
        $broker = $application->owner;

        $this->payload = [

            'Type' => 2,
            'DefinitionName' => 'personalLoanBrokerApplication',
            'Action' => 'RateEstimateCompleted',
            'Application' => [
                'applicant' => [
                    'firstName' => $person->first_name,
                    'middleName' => $isLocal ? 'CC RSONE' : $person->middle_name,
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
                    'income' => (int) $this->sumMonthlyNetIncome($incomes) ?? 0, // * sum of current and secondary of primary person?
                    'numberOfDependants' => $this->calculateNumberOfDepedants($income->number_of_dependants) ?? 0,
                ],
                'address' => $this->formatAddress($address),
                'expenses' => [
                    'netLivingExpenses' => $totalExpenses ?? 0,
                    'netLivingExpensesFrequency' => 'Monthly',
                    'forseeRepaymentAbilityChange' => false,
                    'foodAndGroceries' => [
                        'amount' => $expense->living_food_and_clothing ?? null,
                        'frequency' => 'Monthly',
                    ],
                    'utilities' => [
                        'amount' => $expense->living_utilities_and_rates ?? null,
                        'frequency' => 'Monthly',
                    ],
                    'phoneAndInternet' => [
                        'amount' => $expense->living_tv_and_communications ?? null,
                        'frequency' => 'Monthly',
                    ],
                    'transport' => [
                        'amount' => $expense->living_transport ?? null,
                        'frequency' => 'Monthly',
                    ],
                    'others' => [
                        'amount' => $otherExpenses ?? null,
                        'frequency' => 'Monthly',
                    ],
                ],
                'housing' => [
                    'ownershipStatus' => $ownershipStatus,
                    'propertyValue' => $this->mapPropertyValue($assets, $ownershipStatus),
                    'monthlyMortgage' => $this->mapMonthlyMortgage($expenses, $ownershipStatus) ?? 0,
                    'mortgageBalance' => $this->mapMortgageBalance($liabilities, $ownershipStatus) ?? 0,
                ],
                'income' => [
                    'hasYTDDetail' => true,
                    'employmentStartDate' => $employmentStartDate,
                    'netIncome' => (int) $this->sumMonthlyNetIncome($incomes) ?? 0,
                    'netIncomeFrequency' => 'Monthly',
                    'spouseNetIncome' => ($spouse != null) ? (int) $this->sumMonthlyNetIncome($spouseIncomes) : 0,
                    'spouseNetIncomeFrequency' => 'Monthly',
                    'hasOtherIncome' => $secIncomesArr != null ? true : false,
                    'other' => $secIncomesArr ?? [],
                ],
                'employment' => [
                    $employmentArr, // * Employment can be 1 or more
                ],
                'bank' => [
                    'accountNumber' => $loan->bank_account_number ?? '00000000',
                ],
                'broker' => [
                    'brokerEmail' => $isLocal ? 'carol.he+positivelending2@plenti.com.au' : $broker->email,
                    'brokerageAmount' => $this->getPersonalBrokerageAmount($loan) ?? 0,
                    'rateDiscount' => (int) $loan->customer_discount_rate * 100 ?? 0,
                ],
                'debts' => $debtsArr, // * Debts can be 1 or more
                'loan' => [
                    'amount' => $loan->lead_loan_amount ?? 0,
                    'purpose' => $this->enums['purpose'][$loan->personal_loan_reason] ?? null,
                    'purposeReason' => $this->enums['purpose'][$loan->personal_loan_reason] == 'Other' ? $loan->personal_loan_reason : null,
                    'term' => $this->getRequestedTerm($loan->quoted_term_months),
                ],
                'termsAndConditions' => [
                    'privacyAgreement' => LenderHelpers::getCommitment($commitedTerms, 'plenti-privacy-001'),
                    'creditReportingAgreement' => LenderHelpers::getCommitment($commitedTerms, 'plenti-credit-reporting-001'),
                    'creditGuideConfirmation' => LenderHelpers::getCommitment($commitedTerms, 'plenti-credit-guide-001'),
                ],
                'borrowerMetaInfo' => [
                    'sourceFromApi' => true,
                ],
                'balloonPayment' => [
                    'enableBalloonPayment' => ! empty($loan->quoted_balloon) ? true : false,
                    'balloonPaymentAmount' => $loan->quoted_balloon ?? 0,
                    'balloonPaymentPercentage' => $loan->quoted_balloon > 0 ? ($loan->quoted_balloon / $purchase->required_loan_amount) * 100 : 0,
                    'customerReason' => $loan->lender_plenti_customer_reason ?? null,
                    'customerReasonExplanation' => $loan->lender_plenti_customer_reason_explanation ?? null,
                    'customerPaidMethodWhenLoanDue' => $loan->lender_plenti_customer_paid_method_when_loan_due ?? null,
                ],
            ],
        ];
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
