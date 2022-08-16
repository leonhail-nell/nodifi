<?php

namespace App\Nodifi\Lenders\Traits;

use App\Http\Controllers\SalesforceDataController;
use App\Http\Helpers\LeadRelatedDataHelpers as Helpers;
use App\Http\Helpers\Nodifi\Api\ProxyHelpers;
use Illuminate\Support\Facades\Log;

trait Plenti
{
    public function getCurrentOccupancy($occupancies)
    {
        return ProxyHelpers::getCurrentOccupancy($occupancies);
    }

    public function getCurrentIncome($incomes)
    {
        return ProxyHelpers::getCurrentIncome($incomes);
    }

    public function getTimeInEmploymentMonths($incomes)
    {
        return ProxyHelpers::getTimeInEmploymentMonths($incomes);
    }

    public function getTimeInEmploymentYears($incomes)
    {
        $months = $this->getTimeInEmploymentMonths($incomes);

        return $months / 12;
    }

    public function getComparisonRate($termInMonths, $monthlyPayment, $amountFinance, $balloon)
    {
        return round(ProxyHelpers::RATE($termInMonths, $monthlyPayment, $amountFinance, $balloon) * 12 * 100, 2);
    }

    public function getCurrentAddressOccupancy($occupancies)
    {
        $previousAddress = [];

        foreach ($occupancies as $key => $occupancy) {
            if ($occupancy->occupancy_situation == 'Current') {
                $address['Current Address'] = $occupancy->address;
                $address['Current Occupancy'] = $occupancy;
            } else {
                $previousAddress[] = [
                                        'address' => $occupancy->address,
                                        'date' => $occupancy->start_date->format('Y-m-d'),
                                        'occupancy' => $occupancy,
                                    ];
            }
        }

        if (! empty($previousAddress)) {

            // $previousAddress = array('2012-11-01', '2014-12-01', '2014-03-31');

            usort($previousAddress, function ($a, $b) {
                return new \DateTime($a['date']) <=> new \DateTime($b['date']);
            });

            $mostRecentPrevAddr = end($previousAddress);

            $address['Previous Address'] = $mostRecentPrevAddr['address'];
            $address['Previous Occupancy'] = $mostRecentPrevAddr['occupancy'];
        }

        return $address;
    }

    public function formatAddress($address)
    {
        $payloadAddress['residentialAddress'] = [
            'streetNumber' => $address['Current Address']->street_number,
            'street' => $address['Current Address']->street_name. ' ' . $address['Current Address']->street_type,
            'suburb' => $address['Current Address']->suburb,
            'postCode' => $address['Current Address']->postcode,
            'state' => $this->enums['state'][$address['Current Address']->state] ?? $address['Current Address']->state,
            'yearsAtAddress' => $this->getYearsResidency($address['Current Occupancy']->start_date, date('Y-m-d 00:00:00')),
        ];

        if (isset($address['Previous Address'])) {
            $payloadAddress['previousAddress'] = [
                'streetNumber' => $address['Previous Address']->street_number,
                'street' => $address['Previous Address']->street_name . ' '. $address['Previous Address']->street_type,
                'suburb' => $address['Previous Address']->suburb,
                'postCode' => $address['Previous Address']->postcode,
                'state' => $this->enums['state'][$address['Previous Address']->state] ?? $address['Previous Address']->state,
                'yearsAtAddress' => $this->getYearsResidency($address['Previous Occupancy']->start_date, $address['Current Occupancy']->start_date),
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

            return (int) $amount;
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

            return (int) $amount;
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

            return (int) $amount;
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

            return (int) $amount;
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

    public function mapOwnershipStatusFullapp($assets, $currentOccupancy)
    {
        $residentialSituation = $currentOccupancy->residential_situation;

        if ($residentialSituation == 'Mortgage - Owner Occupied') {
            return 'OwnAHomeWithMortgage';
        } elseif ($residentialSituation == 'Own Outright') {
            return 'OwnAHomeWithoutMortgage';
        }

        $notMortgageArr = ['Employer Provided', 'Renter - Agent', 'Renter - Private'];

        if ($assets) {
            foreach ($assets as $key => $asset) {
                $Akind = Helpers::getKindName('Asset', $asset->kind->id);

                // * If asset Investment Property && residential != Mortgage - Owner Occupied
                // * && Investment Property Asset has related Mortgage Liability then TenantWithMortgage else TenantWithoutMortgage

                if ($Akind == 'Investment Property') {
                    $liabilities = $asset->liabilities;

                    if ($liabilities) {
                        foreach ($liabilities as $key => $liability) {
                            $Lkind = Helpers::getKindName('Liability', $liability->kind->id);

                            //* 'Employer Provided', 'Renter - Agent', 'Renter - Private'
                            if (in_array($residentialSituation, $notMortgageArr)) {
                                if (strpos($Lkind, 'Mortgage') !== false) {
                                    $residential = 'TenantWithMortgage';
                                } else {
                                    $residential = 'TenantWithoutMortgage';
                                }
                            }

                            //* Living With Parents
                            if ($residentialSituation == 'Living With Parents') {
                                if (strpos($Lkind, 'Mortgage') !== false) {
                                    $residential = 'TenantWithMortgage';
                                } else {
                                    $residential = 'LivingWithParents';
                                }
                            }

                            //* Boarding
                            if ($residentialSituation == 'Boarding') {
                                if (strpos($Lkind, 'Mortgage') !== false) {
                                    $residential = 'TenantWithMortgage';
                                } else {
                                    $residential = 'Boarder';
                                }
                            }
                        }
                    } else {
                        $residential = 'TenantWithoutMortgage';
                    }
                }
            }
        }

        return $residential;
    }

    public function sumLivingExpenses($expenses)
    {
        $exclude = ['living_food_and_clothing', 'living_utilities_and_rates', 'living_tv_and_communications', 'living_transport'];
        $livingKey = null;
        $totalExpenses = null;
        $otherExpenses = null;

        foreach ($expenses as $key => $expense) {
            $attributes = array_keys($expense->toArray());

            // echo $key;

            // echo "<br>";

            $kind = Helpers::getKindName('Expense', $expense->kind->id);

            if ($kind == 'Living Expenses') {
                $livingKey = $key;
            }

            foreach ($attributes as $keys => $value) {
                if (strpos($value, 'living_') !== false) {
                    if (! in_array($value, $exclude) && $expense->$value != null) {
                        $otherExpenses[] = $expense->$value;
                    }

                    if ($expense->$value != null) {
                        $totalExpenses[] = $expense->$value;
                    }
                }
            }
        }

        $expenseObj = $expenses[$livingKey] ?? null;

        if (is_array($totalExpenses) && is_array($otherExpenses)) {
            return [array_sum($totalExpenses), array_sum($otherExpenses), $expenseObj];
        }
    }

    public function getNonBorrowerSpouse($people)
    {
        foreach ($people as $person) {
            if ($person->isNonBorrorwer()) {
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
                'type' => $enum['income_type'][$kind] ?? null,
                'amount' => (int) $income->net_monthly_amount ?? 0,
                'frequency' => 'Monthly'
            ];
        }

        return $secIncome;
    }

    public function getYearsResidency($start_date, $end_date)
    {
        $acceptedYears = [0, 1, 2, 3, 4, 5, 10];

        $start = \Carbon\Carbon::parse(strtotime($start_date));
        $end = \Carbon\Carbon::parse(strtotime($end_date));

        $numberOfYears = $end->diff($start)->format('%y');

        if (in_array($numberOfYears, $acceptedYears)) {
            return $numberOfYears;
        } else {
            return $this->calculateNumberofAcceptedYears($numberOfYears);
        }
    }

    private function calculateNumberofAcceptedYears($y)
    {
        if ($y == 0) {
            return 0;
        } elseif ($y >= 1 && $y < 2) {
            return 1;
        } elseif ($y >= 2 && $y < 3) {
            return 2;
        } elseif ($y >= 3 && $y < 4) {
            return 3;
        } elseif ($y >= 4 && $y < 5) {
            return 4;
        } elseif ($y >= 5 && $y < 9) {
            return 5;
        } else {
            return 10;
        }
    }

    public function mapEmployment($income, $enum)
    {
        $type = null;
        $kind = Helpers::getKindName('Income', $income->kind->id);

        $end = \Carbon\Carbon::parse(strtotime(date('Y-m-d 00:00:00')));
        $start = \Carbon\Carbon::parse(strtotime($income->start_date));

        $numberOfYears = $end->diff($start)->format('%y');
        $numberOfMonths = $end->diff($start)->format('%m');

        if ($income->employment_job_status) {
            $type = $enum['employment_type'][$income->employment_job_status];
        }

        if ($type != null) {
            return [
                'type' => $type,
                'employer' => $income->employer_name ?? 'N/A',
                'industry' => $income->lender_plenti_industry ?? null,
                'occupation' =>  $income->lender_plenti_occupation ?? null,
                'years' => $numberOfYears,
                'months' => $numberOfMonths,
                'isCurrent' => true,
            ];
        }
    }

    public function mapDebts($liabilities, $enum)
    {
        $debts = [];

        if ($liabilities) {
            foreach ($liabilities as $key => $liability) {
                $kind = Helpers::getKindName('Liability', $liability->kind->id);
                $type = $enum['debt_type']["$kind"] ?? null;

                // echo $kind;
                // echo "<br>";

                // * If type doesn't exit do not map ? -------------------------------------

                if ($type) {
                    $expenses = $liability->expenses->toArray();

                    $sumClaimedMonthlyRepayment = 0;
                    foreach ($expenses as $k => $expense) {
                        $sumClaimedMonthlyRepayment += $expense['payment_amount'];
                    }

                    $debts[] = [
                        'type' => $type,
                        'balance' => (int) $liability->amount_owing,
                        'payoffFullEveryMonth' => false,
                        'limit' => (int) $liability->credit_limit,
                        'claimedLoanAmount' => (int) $liability->amount_financed ?? 0,
                        'claimedMonthlyRepayment' => (int) $sumClaimedMonthlyRepayment,
                    ];
                }
            }
        }

        return $debts;
    }

    public function calculateNumberOfDepedants($d)
    {
        if ($d >= 10) {
            return 10;
        }

        return $d;
    }

    public function getKnockOuts($loan, $person)
    {
        $excludeMonths = ['12', '24', '48', '72'];

        if (in_array($loan->requested_term_months, $excludeMonths) || is_null($loan->requested_term_months)) {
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
            'data'   => [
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
            $totalLoanAmount = $loan->requested_required_loan_amount;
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

    public function sumMonthlyNetIncome($incomes)
    {
        $sum = 0;

        if ($incomes != null) {
            foreach ($incomes as $income) {

                if ($income->income_situation == 'Current' /*|| $income->income_situation == 'Secondary'*/) {

                    $sum += $income->net_monthly_amount;
                }
            }
        }

        return $sum;
    }

    public function getRequestedTerm($requestedTerm)
    {
        // * 6 9 12 18 24 36 48 60

        if ($requestedTerm > 60) {
            return 60;
        }

        return $requestedTerm;
    }

    public function getAssetBrokerageAmount($quote, $loan)
    {
        $quoteResult = json_decode($quote->results, true);

        if (isset($quoteResult['lenders']['nod-asset-plenti'])) {
            $naf = $quoteResult['lenders']['nod-asset-plenti']['actual-payment']['naf'];
        } else {
            abort('400', 'NAF is required to submit this application.');
        }

        $maxAllowableOrigin = min(990, $naf * 0.08);

        return min($loan->requested_broker_fee, $maxAllowableOrigin) ?? 0;
    }

    public function getPersonalBrokerageAmount($loan)
    {
        return min($loan->requested_broker_fee, 3000);
    }

    public function getOriginationFee($loanAmount, $requestedBrokerFee)
    {
        return min(3000, ($loanAmount * 0.10), $requestedBrokerFee);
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
}
