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
    
    public function getNumberOfDebts($loan_purpose, $liabilities)
    {
        if($loan_purpose == "Debt Consolidation"){
            return $liabilities->where("to_be_paid_out","Yes")->count();
        }
        
        return 0;
    }
    
    public function getDebtsDetails($liabilities)
    {
        $liabilities = $liabilities->where("to_be_paid_out","Yes");
        $debtsDetails = [];
        $ctr = 1;
        
        foreach ($liabilities as $liability) {
            
            $details = [
                "debt_payee_".$ctr => $liability->kind->name,
                "debt_amount_".$ctr => $liability->amount_owing
            ];
            
            $debtsDetails = array_merge($debtsDetails, $details);
            $ctr++;
        }
        
        return $debtsDetails;
    }
    
    public function getCurrentOccupancy($occupancies)
    {
        return ProxyHelpers::getCurrentOccupancy($occupancies);
    }
    
    public function getCurrentIncome($incomes)
    {
        return ProxyHelpers::getCurrentIncome($incomes);
    }
    
    public function getDurationMonths($incomes,$situation)
    {
        if($situation == "current"){
            return floor(ProxyHelpers::getTimeInEmploymentMonths($incomes));
        } else {
            return floor(ProxyHelpers::getTimeInPreviousEmploymentMonths($incomes));
        }
    }
    
    public function getEmployerIncomeDetails($incomes, $enums)
    {
        $details = [];
        
        foreach ($incomes as $income) {
            if(in_array($income->kind->name,['PAYG Employment','Self-Employed'])){
                
                $employmentStatus = $enums['employment_status'][$income->employment_job_status];
                
                $prefix = ($income->income_situation == "Previous") ? "previous_" : "";
                
                $details[$prefix.'job_description'] = $income->job_title;
                $details[$prefix.'employer_name'] = $income->employer_name;
                
                if($employmentStatus == "self_employed"){
                    $details[$prefix.'employer_australian_business_number'] = $income->abn;
                } else {
                    $details[$prefix.'employer_primary_contact_phone_number'] = $income->employment_contact_phone;
                }
                
                if($employmentStatus == "other"){
                    $details[$prefix.'other_employment_description'] = $income->kind->name;
                }
                  
                
            } else {
                
                $details['income_after_tax'] = (empty($income->net_income)) ? 0 : $income->net_income;
                $details['income_frequency'] = $enums['income_frequency'][$income->income_period];
                $details['other_income_after_tax'] = 0;
                
                $details['annual_bonus'] = (empty($income->net_income)) ? 0 : $income->net_income;
                $details['sales_incentive_commission'] = (empty($income->net_income)) ? 0 : $income->net_income;
                
            }
        }
        
        return $details;
    }
    
    public function getLivingExpensesDetails($expenses)
    {
        $details = [
            "general_wellbeing" => 0,
            "residence_cost" => 0,
            "transport_insurance" => 0,
            "other_living_expenses" => 0
        ];
        
        foreach ($expenses as $expense) {
            
            $details['general_wellbeing'] += ($expense->living_food_and_clothing + $expense->living_lifestyle + $expense->living_insurance);
            
            $details['residence_cost'] += ($expense->living_utilities_and_rates + $expense->living_tv_and_communications + $expense->living_insurance);
            
            $details['transport_insurance'] += $expense->living_transport;
            
            $details['other_living_expenses'] += ($expense->living_child_care_fees + $expense->living_family_maintenance + $expense->living_education + $expense->living_other_living_expenses);
        }
        
        return $details;
    }
    
    public function getPrimaryIdType($person)
    {
        if(!empty($person->drivers_licence_number)){
            return "driver_licence";
        } else {
            return "passport";
        }
    }
    
    public function getAddresses($occupancies, $enums)
    {
        $excludedFields = ['id','application_id','location_id','created_at','updated_at'];
       
        $addresses['length_residence'] = $this->getLengthResidence($occupancies);
        
        $occupancies = $occupancies->take(2);
        
        foreach ($occupancies as $occupancy) {

            if ($occupancy->occupancy_situation == 'Current') {
                
                $address = $occupancy->address->makeHidden($excludedFields);
                $fullAddress = implode(" ",$address->toArray());
                $street_type = in_array(strtoupper($address->street_type), $enums['street']) ? strtoupper($address->street_type) : "STREET";
                
                $currAddresses = [
                    "address" => $fullAddress,
                    "current_unit_number" => "",
                    "current_street_number" => $address->street_number,
                    "current_street_name" => $address->street_name,
                    "current_street_type" => $street_type,
                    "current_postcode" => $address->postcode,
                    "current_suburb" => $address->suburb,
                    "current_state" => $enums['state'][$address->state],
                    "current_country" => $address->country
                ];
                
                $addresses = array_merge($addresses,$currAddresses);

            } else {

                // NOTE: gets the recently previous address
                $address = $occupancy->address->makeHidden($excludedFields);
                $fullAddress = implode(" ",$address->toArray());
                $street_type = in_array(strtoupper($address->street_type), $enums['street']) ? strtoupper($address->street_type) : "STREET";
                
                $prevAddresses = [
                    "previous_address" => $fullAddress,
                    "previous_unit_number" => "",
                    "previous_street_number" => $address->street_number,
                    "previous_street_name" => $address->street_name,
                    "previous_street_type" => $street_type,
                    "previous_postcode" => $address->postcode,
                    "previous_suburb" => $address->suburb,
                    "previous_state" => $enums['state'][$address->state],
                    "previous_country" => $address->country
                ];
                
                $addresses = array_merge($addresses,$prevAddresses);
                
            }
        }
        
        return $addresses;
    }
    
    public function getLengthResidence($occupancies)
    {
        $termCurrentResidential = ProxyHelpers::getTermCurrentResidential($occupancies);
        $termPreviousResidential = ProxyHelpers::getTermPreviousResidential($occupancies);
        
        return ($termCurrentResidential + $termPreviousResidential);
    }
    
}