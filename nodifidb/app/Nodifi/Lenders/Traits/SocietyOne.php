<?php

namespace App\Nodifi\Lenders\Traits;

use App\Http\Helpers\Nodifi\Api\ProxyHelpers;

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

    public function getOriginationFee($requestedBrokerFee)
    {
        return min(990, $requestedBrokerFee);
    }
}
