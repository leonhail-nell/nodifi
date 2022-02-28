<?php

namespace App\Nodifi\Lenders\Traits;

use App\Http\Helpers\Nodifi\Api\ProxyHelpers;
use App\Http\Helpers\LeadRelatedDataHelpers as Helpers;
use App\Http\Helpers\LenderHelpers;

trait SocietyOne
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

    public function getTermMonthsCurrentResidential($occupancies)
    {
        return ProxyHelpers::getTermCurrentResidential($occupancies);
    }

    public function getTermYearsCurrentResidential($occupancies)
    {
        $months = $this->getTermMonthsCurrentResidential($occupancies);

        return $months / 12;
    }

    public function getMaritalStatusMapping($maritalStatus)
    {
        return ($maritalStatus === 'DeFacto') ? 'Defacto' : $maritalStatus;
    }

    public function getComparisonRate($termInMonths, $monthlyPayment, $amountFinance, $balloon)
    {
        return round(ProxyHelpers::RATE($termInMonths, $monthlyPayment, $amountFinance, $balloon) * 12 * 100, 2);
    }

    public function getNonBorrowerSpouse($people)
    {
        foreach ($people as $person) {
            if ($person->isNonBorrorwer()) {
                return $person;
            }
        }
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

    public function getNumberOfStay($start_date, $end_date, $interval) //* interval - m or y
    {
        $start = \Carbon\Carbon::parse(strtotime($start_date));
        $end = \Carbon\Carbon::parse(strtotime($end_date));

        return $end->diff($start)->format('%'.$interval);
    }

    public function sumLivingExpenses($expenses)
    {
        $totalExpenses = 0;

        foreach ($expenses as $key => $expense) {
            $attributes = array_keys($expense->toArray());

            $kind = Helpers::getKindName('Expense', $expense->kind->id);

            if ($kind == 'Living Expenses') {
                $livingKey = $key;
            }

            foreach ($attributes as $keys => $value) {
                if (strpos($value, 'living_') !== false) {

                    if ($expense->$value != null) {
                        $totalExpenses += $expense->$value;
                    }
                }
            }
        }

        return $totalExpenses;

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

    public function getSecondaryIncomes($secondaryIncomes, $enum)
    {
        $secIncome = [];

        foreach ($secondaryIncomes as $income) {
            
            // echo $income->employment_job_status; echo "<br>";

            $secIncome[] = [
                'type' =>  $enum['income_type'][$income->employment_job_status] ?? 'Other',
                'name' => $income->employer_name ?? 'N/A',
                'amount' => !empty($income->net_standard_pay) ? (int) $income->net_standard_pay : (int) $income->investment_income,
                'frequency' => 'Monthly',
            ];
        }

        return $secIncome;
    }
    
    public function getOriginationFee($requestedBrokerFee)
    {
        return min(990, $requestedBrokerFee);
    }

    public function mapDebts($liabilities, $enum)
    {
        $debts = [];

        if ($liabilities) {

            foreach ($liabilities as $key => $liability) {

                $jointMortgage = false;

                $kind = Helpers::getMostParentKindName('Liability', $liability->kind->id);
                $type = $enum['debt_type'][$kind] ?? null;

                if ($type) {
                    $expenses = $liability->expenses->toArray();

                    $sumClaimedMonthlyRepayment = 0;
                    foreach ($expenses as $k => $expense) {
                        $sumClaimedMonthlyRepayment += $expense['payment_amount'];
                    }

                    // echo $kind . ' -- ' .$sumClaimedMonthlyRepayment; echo "<br>";

                    //* If mortgage belongs to Non borrower spouse and main applicant then set jointMortgage to true

                    if ($type == 'Mortgage') {

                        if (count($liability->people) > 1) {
                            
                            foreach ($liability->people as $key => $person) {
                                
                                if ($person->isNonBorrorwer()) {

                                    $jointMortgage = true;
                                } 
                            }
                        }                        
                    }

                    $debts[] = [
                        'type' => $type,
                        'financialInstitution' => $liability->financial_institution,
                        'consolidate' => $type == 'Mortgage' ? true : false,
                        'limit' => (int) $liability->credit_limit ?? 0,
                        'amountOwing' => (int) $liability->amount_owing ?? 0,
                        'repaymentAmount' => (int) $sumClaimedMonthlyRepayment ?? 0,
                        'repaymentFrequency' => $enum['frequency'][$expense['payment_frequency']],
                        'jointMortgage' => $jointMortgage,
                    ];
                }
            }
        }

        return $debts;
    }

    public function sumRental($expenses)
    {
        $amount = 0;

        if (!empty($expenses)) {

            foreach ($expenses as $key => $expense) {

                $related_kind = Helpers::getKindName('Expense', $expense->kind->id);

                if (strpos($related_kind, 'Renter') !== false) {

                    $amount += $this->getMonthlyPayment($expense->payment_frequency , $expense->payment_amount);
                }
            }

            return (int) $amount;
        }
    }

    public function getMonthlyPayment($repaymentFrequency, $repaymentAmount)
    {
        if ($repaymentFrequency == 'Weekly') {
            return ($repaymentAmount * 52) / 12;
        } elseif ($repaymentFrequency == 'Fortnightly') {
            return ($repaymentAmount * 26) / 12;
        }else{
            return $repaymentAmount;
        }
    }

    public function mapAssets($assets, $enum)
    {
        if (!empty($assets)) {

        $assetsArr = [];

            foreach ($assets as $key => $asset) {

                $address = $asset->address;
                if ($address) {
                    $state = $enum['state'][$address->state] ?? $address->state;
                }

                $kind = Helpers::getMostParentKindName('Asset', $asset->kind->id);

                $assetsArr[] =  [
                    'ownership' => 'Dealer sale', // * dont know where to map this
                    'assetType' => 'Motor vehicle', // * need to map this
                    'make' => $asset->make ?? null,
                    'model' => $asset->model ?? null,
                    'registrationNumber' => null,
                    'state' => $state ?? null
                ];
            }

            return $assetsArr;
        }
    }

    public function mapTerms($term)
    {
        switch ($term) {
            case 12:
            case 24:
                return 2;
                break;
            case 48:
            case 60:
                return 5;
                break;
            case 72:
            case 84:
                return 7;
                break;
            default:
                return 3;
                break;
        }

    }

    public function getVisaStatus($person)
    {
        if (!empty($person->lender_society_one_visa_status)) {
            
            return $person->lender_society_one_visa_status;
        }

        if ($person->primary_country_of_citizenship == 'Australia' || $person->secondary_country_of_citizenship == 'Australia' ) {
            
            return 'Australian Citizen';

        }

        return 'Permanent Resident';

    }

}
