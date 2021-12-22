<?php

namespace App\Nodifi\Lenders\Traits;

use App\Http\Helpers\Nodifi\Api\ProxyHelpers;

trait NowFinance
{
    public function getOriginationFeeCriteria($amount)
    {
        switch($amount){
            case $amount >= 5000 && $amount <= 7999:
                return 550;
            break;
            
            case $amount >= 8000 && $amount <= 9999:
                return 880;
            break;
            
            case $amount >= 10000 && $amount <= 19999:
                return 990;
            break;
            
            case $amount >= 20000 && $amount <= 50000:
                return 1650;
            break;
            
            // 50001+
            default:
                return 1990;
            break;
        }
    }
    
    public function getNumberOfDebts($loan_purpose)
    {
        if($loan_purpose == "Debt Consolidation"){
            return 0;
        }
        
        return 0;
    }
    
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
    
    public function getPrimaryIdType($person)
    {
        if(!empty($person->drivers_licence_number)){
            return "driver_licence";
        } else {
            return "passport";
        }
    }
}