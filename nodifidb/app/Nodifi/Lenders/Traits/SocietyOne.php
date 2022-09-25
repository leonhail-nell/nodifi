<?php

namespace App\Nodifi\Lenders\Traits;

use App\Http\Helpers\LeadRelatedDataHelpers as Helpers;
use App\Http\Helpers\Nodifi\Api\ProxyHelpers;
use Carbon\Carbon;

trait SocietyOne
{
    use CommonHelper;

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

    public function getNonBorrowerSpouse($people)
    {
        foreach ($people as $person) {
            if ($person->isNonBorrower()) {
                return $person;
            }
        }
    }

    public function getNumberOfStay(Carbon $startDate, Carbon $endDate, $interval) //* interval - m or y
    {
        $method = ($interval == 'y') ? 'diffInYears' : 'diffInMonths';

        return $endDate->{$method}($startDate);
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

    public function getSecondaryIncomes($secondaryIncomes, $enum, $person)
    {
        $secIncome = [];

        foreach ($secondaryIncomes as $income) {

            // echo $income->employment_job_status; echo "<br>";

            $employmentJobStatus = $this->employmentJobStatusMapping($person, data_get($income, 'employment_job_status'));

            $secIncome[] = [
                'type' =>  data_get($this->enums, "income_type.{$employmentJobStatus}") ?? 'Other',
                'name' => $income->employer_name ?? 'N/A',
                'amount' => ! empty($income->net_standard_pay) ? (int) $income->net_standard_pay : (int) $income->investment_income,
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
                                if ($person->isNonBorrower()) {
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

        if (! empty($expenses)) {
            foreach ($expenses as $key => $expense) {
                $related_kind = Helpers::getKindName('Expense', $expense->kind->id);

                if (strpos($related_kind, 'Renter') !== false) {
                    $amount += $this->getMonthlyPayment($expense->payment_frequency, $expense->payment_amount);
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
        } else {
            return $repaymentAmount;
        }
    }

    public function mapAssets($assets, $enum)
    {
        if (! empty($assets)) {
            $assetsArr = [];

            foreach ($assets as $key => $asset) {
                $address = $asset->address;
                if ($address) {
                    $state = $enum['state'][$address->state] ?? $address->state;
                }

                $kind = Helpers::getMostParentKindName('Asset', $asset->kind->id);

                $assetsArr[] = [
                    'ownership' => 'Dealer sale', // * dont know where to map this
                    'assetType' => 'Motor vehicle', // * need to map this
                    'make' => $asset->make ?? null,
                    'model' => $asset->model ?? null,
                    'registrationNumber' => null,
                    'state' => $state ?? null,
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
        if (! empty($person->lender_society_one_visa_status)) {
            return $person->lender_society_one_visa_status;
        }

        if ($person->primary_country_of_citizenship == 'Australia' || $person->secondary_country_of_citizenship == 'Australia') {
            return 'Australian Citizen';
        }

        return 'Permanent Resident';
    }
}
