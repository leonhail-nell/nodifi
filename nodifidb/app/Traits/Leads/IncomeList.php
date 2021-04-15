<?php

namespace App\Traits\Leads;

use App\Http\Helpers\LeadRelatedDataHelpers as Helpers;

trait IncomeList
{
    private $resource, $object, $levin, $count, $roleList;
    
    private function getIncomeList($incomes, $roleList, $levin)
    {
        $this->resource = "Income";
        $this->sf_object = "Income1__c";
        $this->levin = $levin;
        $this->count = 0;
        $this->roleList = $roleList;
        
        // dd($roleList);
        
        return array_map(function($income) {
            
            $relationships  = $income['relationships'];
            $attributes     = $income['attributes'];
            $kind           = $relationships['kind']['data']['id'];
            $accounts       = array($relationships['businesses']['data'],$relationships['people']['data']);
            
            $this->count++;
            
            return $this->getIncomeMapping($attributes,$kind, $accounts);
        
        }, $incomes);
        
    }

    private function getIncomeMapping($attributes, $kind, $accounts)
    {
        
        $is_child = true;
            
        list($related_kind_name) = Helpers::getParentChildKind($this->resource, $kind);
        
        return [
            "RecordTypeId"   => Helpers::getRecordTypeId($this->sf_object, $related_kind_name),
            "Income_Type__c" => $related_kind_name,
            "Role__c"       => Helpers::getRoleBelongsToFO($accounts, $this->role_list),
            "Application1__c" => "levin-".$this->levin."-Application__c-0",
            "Income_Situation__c" => $attributes['income-situation'],
            "Income_Period__c" => $attributes['income-period'],
            "Benefit_Amount__c" => $attributes['benefit-amount'],
            "Lead_Employment_Type__c" => $attributes['benefit-amount'],
            "Benefit_Amount__c" => $attributes['benefit-amount'],
            "Benefit_Amount__c" => $attributes['benefit-amount'],
            "Benefit_Amount__c" => $attributes['benefit-amount'],
            "Benefit_Amount__c" => $attributes['benefit-amount'],
            "Benefit_Amount__c" => $attributes['benefit-amount'],
            "Benefit_Amount__c" => $attributes['benefit-amount'],
            "Benefit_Amount__c" => $attributes['benefit-amount'],
            "Benefit_Amount__c" => $attributes['benefit-amount'],
            "Benefit_Amount__c" => $attributes['benefit-amount'],
            "Benefit_Amount__c" => $attributes['benefit-amount'],
            "Benefit_Amount__c" => $attributes['benefit-amount'],
            "Benefit_Amount__c" => $attributes['benefit-amount'],
            "Benefit_Amount__c" => $attributes['benefit-amount'],
            "Income_External_Id__c" => "levin-".$this->levin."-".$this->sf_object."-".$this->count,
            "h_Auto_Create_FO_Share__c" => true
        ];
    }

}

?>