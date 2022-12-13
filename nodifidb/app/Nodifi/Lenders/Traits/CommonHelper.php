<?php

namespace App\Nodifi\Lenders\Traits;

use App\Http\Helpers\Nodifi\Api\ProxyHelpers;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\Gender;
use App\Nodifi\Enum\Values\MaritalStatus;
use App\Traits\FinancialObjectsTotalCalculation;
use DateTime;
use Illuminate\Support\Facades\App;
use League\ISO3166\ISO3166 as CountryCode;

trait CommonHelper
{
    use FinancialObjectsTotalCalculation;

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
            usort($previousAddress, function ($a, $b) {
                return new DateTime($a['date']) <=> new DateTime($b['date']);
            });

            $mostRecentPrevAddr = end($previousAddress);

            $address['Previous Address'] = $mostRecentPrevAddr['address'];
            $address['Previous Occupancy'] = $mostRecentPrevAddr['occupancy'];
        }

        return $address;
    }

    public function employmentJobStatusMapping(?Person $person, ?string $employmentJobStatus): string
    {
        $partKind = data_get($person, 'parentParts.0.kind.name');

        if (blank($employmentJobStatus) &&
                (in_array($partKind, ['Director', 'Beneficial Owner', 'Partner']))) {
            return 'Self-Employed - Company';
        } elseif (! blank($employmentJobStatus)) {
            return $employmentJobStatus;
        }

        return 'Not Gainfully Employed';
    }

    public function netMonthlyAmountMapping(Application $application): float
    {
        if ($application->businesses->isEmpty()) {
            return floor($this->getTotalMonthlyIncome($application->getPrimaryPerson()->incomes) ?? 0);
        } else {
            return floor($this->getTotalMonthlyIncome($application->primaryBusiness()->incomes) ?? 0);
        }
    }

    public function grossAnnualIncomeMapping(Application $application): float
    {
        if ($application->businesses->isEmpty()) {
            return $application->getPrimaryPerson()->incomes
                                ->where('income_situation', '<>', 'Previous')
                                ->sum('gross_annual_income');
        } else {
            return $application->primaryBusiness()->incomes
                                ->where('income_situation', '<>', 'Previous')
                                ->sum('gross_annual_income');
        }
    }

    /**
     * @throws \League\ISO3166\Exception\OutOfBoundsException If country cannot be identified
     */
    public function getCountryCode(?string $countryName = 'Australia'): string
    {
        return data_get(App::make(CountryCode::class)->name($countryName ?: 'Australia'), 'alpha3');
    }

    public function getPersonTitle(Person $person): string
    {
        if (optional(Gender::tryFrom($person->gender))->isFemale() ?: false) {
            return (optional(MaritalStatus::tryFrom($person->marital_status))->isMarried() ?: false) ? 'Mrs' : 'Ms';
        }

        return 'Mr';
    }
}
