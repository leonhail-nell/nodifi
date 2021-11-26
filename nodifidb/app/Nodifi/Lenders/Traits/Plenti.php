<?php

namespace App\Nodifi\Lenders\Traits;

use App\Http\Helpers\Nodifi\Api\ProxyHelpers;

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
        return ($months/12);
    }
    
    public function getComparisonRate($termInMonths, $monthlyPayment, $amountFinance, $balloon)
    {
        return round(ProxyHelpers::RATE($termInMonths, $monthlyPayment, $amountFinance, $balloon)*12 *100, 2);
    }
}