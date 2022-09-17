<?php

namespace App\Nodifi\Lenders\Plenti;

use Illuminate\Support\Arr;
use App\Nodifi\Lenders\Traits\Plenti;
use App\Nodifi\Lenders\Contracts\SubmitsApplications;
use App\Nodifi\Lenders\BaseApi;
use App\Http\Helpers\LenderHelpers;

class SubmitApplication extends BaseApi implements SubmitsApplications
{
    use Plenti;

    private $endpoint = 'lenderApplication';

    private $request;
    private $param = '?version=v2';
    private string $termGroup = 'plenti-asset-submission';

    protected function runLender()
    {
        $this->setPayload();

        $this->setRequest();

        $response = $this->post($this->request, $this->endpoint);

        if (is_array($response)) {
            $this->failed($response['message']);

            return;
        }

        $response = json_decode($response, true);

        $this->saveResponse($response, data_get($response, 'Id'));
    }

    protected function setRequest()
    {
        $this->request = [
            'headers' => ['Content-Type' => 'application/json',
                        'experience' => $this->loanType == 'personal' ? 'Personal' : 'Standard',
                        'partnerId' => config('services.plenti.partner-'.$this->loanType.'-id'), ],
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

        [$totalExpenses, $otherExpenses, $expense] = $this->sumLivingExpenses($expenses);

        $employmentStartDate = (! empty($income->start_date)) ? date('Y-m-d\TH:i:s', strtotime($income->start_date)) : null;

        $secondaryIncomes = $incomes->where('income_situation', 'Secondary');

        $ownershipStatus = $this->mapOwnershipStatusFullapp($assets, $address['Current Occupancy']);

        // * Array Map -------------------------------------

        $secIncomesArr = $this->getSecondaryIncomes($secondaryIncomes, $this->enums);
        $employmentArr = $this->mapEmployment($income, $this->enums);
        $debtsArr = $this->mapDebts($liabilities, $this->enums);

        $broker = $application->owner;

        $this->payload = [

            'Type' => 2,
            'DefinitionName' => $this->loanType == 'personal' ? 'personalLoanBrokerApplication' : 'wholesaleApplication',
            'Action' => 'RateEstimateCompleted',
            'Application' => [
                'applicant' => [
                    'firstName' => $person->first_name,
                    'middleName' => $this->isLocal ? 'CC RSONE' : $person->middle_name,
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
                    'income' => (int) $this->sumMonthlyNetIncome($incomes) ?? 0,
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
                    'ownershipStatus' => $ownershipStatus ?? null,
                    'propertyValue' => $this->mapPropertyValue($assets, $ownershipStatus) ?? 0,
                    'monthlyMortgage' => $this->mapMonthlyMortgage($expenses, $ownershipStatus) ?? 0,
                    'mortgageBalance' => $this->mapMortgageBalance($liabilities, $ownershipStatus) ?? 0,
                    'monthlyRent' => $this->mapMonthlyRent($expenses, $ownershipStatus) ?? 0,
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
                    'brokerEmail' => $this->isLocal ? 'carol.he+positivelending2@plenti.com.au' : $broker->email,
                    'brokerageAmount' => $this->loanType == 'personal' ? $this->getPersonalBrokerageAmount($loan) ?? 0 : $this->getAssetBrokerageAmount($quote, $loan) ?? 0,
                    'rateDiscount' => (int) $loan->customer_discount_rate * 100 ?? 0,
                ],
                'debts' => $debtsArr, // * Debts can be 1 or more
                'loan' => [
                    'amount' => $loan->requested_required_loan_amount ?? 0,
                    'purpose' => $this->enums['purpose'][$loan->personal_loan_reason] ?? null,
                    'purposeReason' => $this->enums['purpose'][$loan->personal_loan_reason] == 'Other' ? $loan->personal_loan_reason : null,
                    'term' => $this->getRequestedTerm($loan->quoted_term_months),
                    'financeType' => $this->enums['finance_type'][$loan->sale_type] ?? null,
                    'saleType' => $this->enums['sale_type'][$loan->sale_type] ?? null,
                    'deposit' => $this->loanType == 'asset' ? (int) $purchase->cash_deposit + (int) $purchase->trade_in_amount ?? 0 : 0,
                    'addon' => '0',
                    'purchasedPrice' => $this->loanType == 'asset' ? (int) $purchase->purchase_price ?? 0 : 0,
                    'vehicleCondition' => $this->loanType == 'asset' ? $purchase->condition ?? null : null,
                    'modelYear' => $this->loanType == 'asset' ? $purchase->year_of_manufacture ?? null : null,
                ],
                'borrowerMetaInfo' => [
                    'sourceFromApi' => true,
                ],
            ],
        ];
        
        $termSlugs = data_get($this->enums, "terms.{$this->loanType}");
        $committedTermSlugs = LenderHelpers::getCommittedTermSlugs($application,$this->termGroup);

        $termsAndConditions = $this->getCommitmentTerms(
            $committedTermSlugs,
            Arr::except($termSlugs, 'balloonPaymentConsentConfirmation')
        );

        //* Require the following attributes if quoted_balloon is greater than 0

        if (! empty($loan->requested_balloon) && $this->loanType == 'asset') {
            $termsAndConditions = array_merge(
                $termsAndConditions,
                $this->getCommitmentTerms(
                    $committedTermSlugs,
                    Arr::only($termSlugs, 'balloonPaymentConsentConfirmation')
                )
            );

            $baloonPayment = [
                'enableBalloonPayment' => ! empty($loan->requested_balloon),
                'balloonPaymentAmount' => (int) $loan->requested_balloon ?? 0,
                'balloonPaymentPercentage' => $loan->requested_balloon > 0 ? round(($loan->requested_balloon / $purchase->required_loan_amount) * 100, 2) : 0,
                'customerReason' => $loan->lender_plenti_customer_reason ?? null,
                'customerReasonExplanation' => $loan->lender_plenti_customer_reason_explanation ?? null,
                'customerPaidMethodWhenLoanDue' => $loan->lender_plenti_customer_paid_method_when_loan_due ?? null,
            ];

            $this->payload['Application']['balloonPayment'] = $baloonPayment;
        }

        data_fill($this->payload, 'Application.termsAndConditions', $termsAndConditions);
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
