<?php

namespace App\Nodifi\Lenders\Traits;

use App\Http\Controllers\SalesforceDataController;
use App\Http\Helpers\DataHelpers;
use App\Http\Helpers\LeadRelatedDataHelpers as Helpers;
use App\Models\Application\Application;
use Carbon\Carbon;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;

trait Plenti
{
    use CommonHelper;

    public function formatAddress($address)
    {
        $payloadAddress['residentialAddress'] = [
            'streetNumber' => $address['Current Address']->street_number,
            'street' => $address['Current Address']->street_name.' '.$address['Current Address']->street_type,
            'suburb' => $address['Current Address']->suburb,
            'postCode' => $address['Current Address']->postcode,
            'state' => $this->enums['state'][$address['Current Address']->state] ?? $address['Current Address']->state,
            'yearsAtAddress' => (string) ($this->getYearsResidency($address['Current Occupancy']->start_date, Carbon::now())),
        ];

        if (isset($address['Previous Address'])) {
            $payloadAddress['previousAddress'] = [
                'streetNumber' => $address['Previous Address']->street_number,
                'street' => $address['Previous Address']->street_name.' '.$address['Previous Address']->street_type,
                'suburb' => $address['Previous Address']->suburb,
                'postCode' => $address['Previous Address']->postcode,
                'state' => $this->enums['state'][$address['Previous Address']->state] ?? $address['Previous Address']->state,
                'yearsAtAddress' => (string) ($this->getYearsResidency($address['Previous Occupancy']->start_date, $address['Current Occupancy']->start_date)),
            ];
        }

        return $payloadAddress;
    }

    public function mapMonthlyRent($expenses, $ownershipStatus)
    {
        $amount = 0;

        if (
            $ownershipStatus == 'TenantWithMortgage' ||
            $ownershipStatus == 'TenantWithoutMortgage' ||
            $ownershipStatus == 'Boarder'
        ) {
            foreach ($expenses as $key => $expense) {

                // echo $expense->kind; echo "<br>";

                $related_kind = Helpers::getKindName('Expense', $expense->kind->id);

                if (strpos($related_kind, 'Renter') !== false) {
                    if ($expense->payment_frequency == 'Weekly') {
                        $amount += ($expense->payment_amount * 4.333);
                    } elseif ($expense->payment_frequency == 'Fortnightly') {
                        $amount += $expense->payment_amount * 2.165;
                    } else {
                        $amount += $expense->payment_amount;
                    }
                }
            }

            return floor($amount);
        }
    }

    public function mapMortgageBalance($liabilities, $ownershipStatus)
    {
        $amount = 0;

        if (
            $ownershipStatus == 'OwnAHomeWithMortgage' ||
            $ownershipStatus == 'TenantWithMortgage'
        ) {
            foreach ($liabilities as $key => $liability) {
                $related_kind = Helpers::getKindName('Liability', $liability->kind->id);

                if ($related_kind == 'Mortgage - Owner Occupied' || $related_kind == 'Mortgage - Investment') {
                    $amount += $liability->amount_owing;
                }
            }

            return floor($amount);
        }
    }

    public function mapMonthlyMortgage($expenses, $ownershipStatus)
    {
        $amount = 0;

        if (
            $ownershipStatus == 'OwnAHomeWithMortgage' ||
            $ownershipStatus == 'TenantWithMortgage'
        ) {
            foreach ($expenses as $key => $expense) {

                // echo $expense->kind; echo "<br>";

                $related_kind = Helpers::getKindName('Expense', $expense->kind->id);

                if ($related_kind == 'Mortgage - Owner Occupied' || $related_kind == 'Mortgage - Investment') {
                    if ($expense->payment_frequency == 'Weekly') {
                        $amount += ($expense->payment_amount * 4.333);
                    } elseif ($expense->payment_frequency == 'Fortnightly') {
                        $amount += $expense->payment_amount * 2.165;
                    } else {
                        $amount += $expense->payment_amount;
                    }
                }
            }

            return floor($amount);
        }
    }

    public function mapPropertyValue($assets, $ownershipStatus)
    {
        $amount = 0;

        if ($ownershipStatus == 'OwnAHomeWithMortgage' ||
            $ownershipStatus == 'OwnAHomeWithoutMortgage' ||
            $ownershipStatus == 'TenantWithMortgage'
        ) {
            foreach ($assets as $key => $asset) {
                $kind = Helpers::getKindName('Asset', $asset->kind->id);

                if ($kind == 'Owner Occupied' || $kind == 'Investment Property') {
                    $amount += $asset->asset_value;
                }
            }

            return floor($amount);
        }
    }

    public function mapOwnershipStatusQuote($quote)
    {
        $isInvestmentProperty = $quote->property_owner;
        $residentialSituation = $quote->residential_status;
        $notMortgageArr = ['Employer Provided', 'Renter - Agent', 'Renter - Private'];

        if ($residentialSituation == 'Mortgage - Owner Occupied') {
            return 'OwnAHomeWithMortgage';
        } elseif ($residentialSituation == 'Own Outright') {
            return 'OwnAHomeWithoutMortgage';
        }

        //* 'Employer Provided', 'Renter - Agent', 'Renter - Private'
        if (in_array($residentialSituation, $notMortgageArr)) {
            if ($isInvestmentProperty == 'yes') {
                $residential = 'TenantWithMortgage';
            } else {
                $residential = 'TenantWithoutMortgage';
            }
        }

        //* Living With Parents
        if ($residentialSituation == 'Living With Parents') {
            if ($isInvestmentProperty == 'yes') {
                $residential = 'TenantWithMortgage';
            } else {
                $residential = 'LivingWithParents';
            }
        }

        //* Boarding
        if ($residentialSituation == 'Boarding') {
            if ($isInvestmentProperty == 'yes') {
                $residential = 'TenantWithMortgage';
            } else {
                $residential = 'Boarder';
            }
        }

        return $residential;
    }

    public function getNonBorrowerSpouse($people)
    {
        foreach ($people as $person) {
            if ($person->isNonBorrower()) {
                return $person;
            }
        }
    }

    public function getSecondaryIncomes($secondaryIncomes, $enum)
    {
        $secIncome = [];

        foreach ($secondaryIncomes as $income) {
            $kind = Helpers::getKindName('Income', $income->kind->id);

            // * "Rent" "Pension" "AdditionalJob" "Benefits" "SpouseIncome" "Other"

            $secIncome[] = [
                'type' => $enum['income_type'][$kind] ?? 'Other',
                'amount' => (string) (floor($income->net_monthly_amount ?? 0)),
                'frequency' => 'Monthly',
            ];
        }

        return $secIncome;
    }

    public function getYearsResidency(?Carbon $startDate, ?Carbon $endDate)
    {
        $acceptedYears = [0, 1, 2, 3, 4, 5, 10];
        $numberOfYears = $endDate->diffInYears($startDate);

        return DataHelpers::getTheNearestNumber($acceptedYears, $numberOfYears);
    }

    public function mapEmployment($income, $person, $enum)
    {
        $startDate = data_get($income, 'start_date');
        $employmentJobStatus = $this->employmentJobStatusMapping($person, data_get($income, 'employment_job_status'));
        $type = data_get($enum, "employment_type.{$employmentJobStatus}");
        $employerName = data_get($income, 'employer_name');
        $years = Carbon::now()->diffInYears($startDate);
        $months = Carbon::now()->diffInMonths($startDate);

        if ($income->businesses->isNotEmpty() && empty($employerName)) {
            $employerName = $income->businesses->first()->business_legal_name;
        }

        if (! blank($type)) {
            return [
                'type' => $type,
                'employer' => $employerName ?? 'N/A',
                'industry' => data_get($income, 'lender_plenti_industry'),
                'occupation' => data_get($income, 'lender_plenti_occupation'),
                'years' => (string) min(25, $years),
                'months' => (string) min(11, $months),
                'isCurrent' => true,
            ];
        }
    }

    public function mapDebts(Collection $liabilities, array $enum, string $loanType): array
    {
        return $liabilities->map(function ($item) use ($enum, $loanType) {
            $kind = data_get($item, 'kind.name');
            $type = data_get($enum, "debt_type.{$kind}");

            if (! blank($type)) {
                $debt = [
                    'type' => data_get($enum, "debt_type.{$kind}"),
                    'balance' => (string) data_get($item, 'amount_owing'),
                    'payoffFullEveryMonth' => false,
                    'limit' => (string) data_get($item, 'credit_limit'),
                    'claimedLoanAmount' => (string) (data_get($item, 'amount_financed') ?? 0),
                    'claimedMonthlyRepayment' => (string) round($this->getTotalMonthlyExpenses($item->expenses()->has('kind')->get())),
                ];

                if ($loanType == 'personal') {
                    $financialInstitution = data_get($item, 'financial_institution');

                    return array_merge(
                        Arr::except($debt, 'payoffFullEveryMonth'),
                        [
                            'interestRate' => data_get($item, 'interest_rate'),
                            'isConsolidated' => filter_var(data_get($item, 'to_be_paid_out'), FILTER_VALIDATE_BOOLEAN),
                            'isClosed' => false,
                            'provider' => data_get($enum, "provider.{$financialInstitution}") ?? 'Other',
                        ]
                    );
                }

                return $debt;
            }
        })->filter()->toArray();
    }

    public function mapNumberOfDependants(int $numberOfDependants): int
    {
        return ($numberOfDependants > 10) ? 10 : $numberOfDependants;
    }

    public function getKnockOuts($loan, $person)
    {
        $excludeMonths = ['12', '24', '48', '72'];
        $termMonths = $this->prefix.'_term_months';

        if (in_array($this->prefix.'_term_months', $excludeMonths) || is_null($this->prefix.'_term_months')) {
            return 'Term Selected Not Acceptable';
        }

        if ($person->number_of_dependants > 10) {
            return 'Number of Dependents should be 0-10';
        }

        if (empty($loan->bank_account_number)) {
            return 'Bank Account Number is required';
        }

        return [
            'status' => 200,
            'data' => [
                'message' => 'User meet the criteria of Plenti API',
            ],
        ];
    }

    public function getResidency($people)
    {
        $isAUCitizen = false;
        $residency = null;

        if ($people->primary_country_of_citizenship == 'Australia' || $people->primary_country_of_citizenship == 'New Zealand') {
            $isAUCitizen = true;
        }

        if ($isAUCitizen || $people->visa_sub_class_id) { // * confirm with Chris if this is AND statement

            $residency = 'auPermanentResident';
        } elseif (! $isAUCitizen && $people->visa_sub_class_id) {
            $residency = 'onVisa';
        } elseif ($isAUCitizen) {
            $residency = 'auNzCitizen';
        } else {
            Log::info('Unable to map Residency.', ['application' => $people->id]);
        }

        return $residency;
    }

    public function getBrokerDetails($email)
    {
        if (config('app.env') == 'local') {
            $email = 'nodifi.user1@nodifi.com.au';
        }

        $salesforce = new SalesforceDataController;
        $broker = $salesforce->fetchBrokerContactById($email);

        if ($broker) {
            return $broker[0]->Contact_Mobile1__c;
        }
    }

    public function getSumLoanAmount($purchases, $loan)
    {
        $totalLoanAmount = 0;
        if ($purchases) {
            $totalLoanAmount = 0;
            foreach ($purchases as $key => $purchase) {
                $totalLoanAmount += $purchase->required_loan_amount;
            }
        } else {
            $totalLoanAmount = $this->loan->lender_loan_amount ?: 0;
        }

        return (int) $totalLoanAmount;
    }

    public function getEmploymentTerm($term)
    {
        $employmentTerm = $term / 12;
        [$whole, $decimal] = explode('.', $employmentTerm);
        $years = $whole;
        $months = substr($decimal, 0, 1);

        return [$years, $months];
    }

    public function getRequestedTerm($requestedTerm): string
    {
        $acceptedYears = [0, 3, 5, 7];
        $monthInYears = ($requestedTerm / 12);
        $years = DataHelpers::getTheNearestNumber($acceptedYears, $monthInYears);

        return $years.' Years';
    }

    public function mapTermInMonths($requestedTerm): string
    {
        return ($requestedTerm > 60) ? '60' : $requestedTerm;
    }

    public function getOriginationFee($loanAmount, $requestedBrokerFee)
    {
        return min(3000, ($loanAmount * 0.10), $requestedBrokerFee);
    }

    public function getDiscountRate(?float $rate): float
    {
        return ($rate < 200) ? $rate : 200;
    }

    public function getUpfrontRepaymentFees($productQuote, $loanAmount)
    {
        $bankFees = 0;
        $monthlyAccountFee = 0;
        $commissionIncGst = 0;
        $originationFee = 0;
        $riskFee = 0;

        foreach ($productQuote['upfrontFees'] as $fee) {
            if ($fee['name'] == 'Credit Assistance Fee') {
                $bankFees = $fee['amount'];
            }

            if ($fee['name'] == 'Brokerage') {
                $originationFee = $fee['amount'];
            }

            if ($fee['name'] == 'Broker Commission') {
                $commissionIncGst = $fee['amount'];
            }

            if ($fee['name'] == 'Risk Assurance Charge') {
                $riskFee = $fee['amount'];
            }
        }

        $bankFees = $bankFees + $riskFee;

        if ($commissionIncGst == 0) {
            $commissionIncGst = ($loanAmount - $bankFees - $originationFee) * 0.02;
        }

        if (! empty($productQuote['repaymentFees'])) {
            $monthlyAccountFee = $productQuote['repaymentFees'][0]['amount'];
        }

        return [$bankFees, $monthlyAccountFee, $commissionIncGst, $riskFee, $originationFee];
    }

    public function getExpenses(Application $application): array
    {
        $livingExpenseFields = ['living_lifestyle', 'living_child_care_fees', 'living_education',
        'living_family_maintenance', 'living_insurance', 'living_other_living_expenses', ];

        $expense = $application->expenses()
                    ->whereHas('kind',
                        fn ($query) => $query->where('name', 'Living Expenses')
                    )->first();

        if (blank($expense)) {
            return [];
        }

        $totalOtherExpense = collect($expense->toArray())
                            ->when(! empty($livingExpenseFields), fn (Collection $fields) => $fields->only($livingExpenseFields))
                            ->sum();

        return [
            'netLivingExpenses' => (string) (floor(data_get($expense, 'payment_amount') ?? 0)),
            'netLivingExpensesFrequency' => 'Monthly',
            'forseeRepaymentAbilityChange' => boolval(data_get($application->getPrimaryPerson(), 'lender_plenti_forsee_repayment')),
            'foodAndGroceries' => [
                'amount' => (string) (floor(data_get($expense, 'living_food_and_clothing'))),
                'frequency' => 'Monthly',
            ],
            'utilities' => [
                'amount' => (string) (floor(data_get($expense, 'living_utilities_and_rates'))),
                'frequency' => 'Monthly',
            ],
            'phoneAndInternet' => [
                'amount' => (string) (floor(data_get($expense, 'living_tv_and_communications'))),
                'frequency' => 'Monthly',
            ],
            'transport' => [
                'amount' => (string) (floor(data_get($expense, 'living_transport'))),
                'frequency' => 'Monthly',
            ],
            'others' => [
                'amount' => (string) (floor(($totalOtherExpense) ?? 0)),
                'frequency' => 'Monthly',
            ],
        ];
    }

    public function getLoan(Application $application, string $loanType, array $enums): array
    {
        $loan = $application->loan;
        $purchase = $application->purchases()->first();
        $personalLoanReason = data_get($loan, 'personal_loan_reason');
        $saleType = data_get($loan, 'sale_type');

        $loan = [
            'amount' => $this->loan->lender_loan_amount ?: 0,
            'purpose' => data_get($enums, "purpose.{$personalLoanReason}"),
            'purposeReason' => data_get($enums, "purpose.{$personalLoanReason}") == 'Other' ? $personalLoanReason : null,
            'term' => $this->mapTermInMonths(data_get($loan, "{$this->prefix}_term_months")),
            'financeType' => data_get($enums, "finance_type.{$saleType}"),
        ];

        if ($loanType == 'asset') {
            return array_merge(
                Arr::except($loan, ['amount', 'purpose', 'purposeReason']),
                [
                    'saleType' => data_get($enums, "sale_type.{$saleType}"),
                    'deposit' => (string) (floor(data_get($purchase, 'cash_deposit') + data_get($purchase, 'trade_in_amount'))),
                    'addon' => '0',
                    'purchasedPrice' => (string) (floor(data_get($purchase, 'purchase_price') ?? 0)),
                    'vehicleCondition' => data_get($purchase, 'condition'),
                    'modelYear' => data_get($purchase, 'year_of_manufacture'),
                ]
            );
        }

        return $loan;
    }

    public function getBalloonPaymentPercentage($quotedBalloon, $loanAmount, $loanTerm): int
    {
        if ($quotedBalloon == 0) {
            return 35;
        }

        $percentage = round(($quotedBalloon / $loanAmount) * 100, 2);

        if ($loanTerm == 36 && ($percentage <= 50)) {
            return 50;
        } else {
            return 35;
        }
    }

    public function mapBsbNumber($bsbNumber, $loanType)
    {
        return ($loanType == 'asset') ? $bsbNumber : ['inputString' => $bsbNumber];
    }
}
