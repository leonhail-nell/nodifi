<?php

namespace App\Traits\Leads;

use App\Http\Helpers\LeadRelatedDataHelpers as Helpers;

trait IncomeList
{
    private $resource, $object, $levin;
    
    private function getIncomeList($incomes, $roleList, $levin)
    {
        $this->resource = "Income";
        $this->sf_object = "Income1__c";
        $this->levin = $levin;
        
        // return array_map(function($income) {
            
        //     $kind       = $income['relationships']['kind']['data']['id'];
        //     $attributes = $income['attributes'];
            
        //     return $this->getIncomeMapping($attributes,$kind);
        
        // }, $incomes);
        
    }

    private function getIncomeMapping($attributes, $kind)
    {
        
        $is_child = true;
            
        $assetType = Helpers::getKindName($this->resource, $kind);
        $subAssetType = Helpers::getKindName($this->resource, $kind, $is_child);
        $recordType = Helpers::getRecordTypeId($this->sf_object,$assetType,$subAssetType);
        
        return [
            "RecordTypeId" => "0126F00000175j3QAA",
            "Income_Type__c" => "Child Support",
            "Role__c" => "levin-1606790157-Role__c-0",
            "Application1__c" => "levin-1606790157-Application__c-0",
            "Income_Situation__c" => "Current Income",
            "Income_Period__c" => "Fortnightly",
            "Benefit_Amount__c" => "1234",
            "Income_External_Id__c" => "levin-1606790157-Income1__c-0",
            "h_Auto_Create_FO_Share__c" => true,
                
                
            "RecordTypeId" => $recordType,
            "Application__c" => "levin-".$this->levin."-Application__c-0",
            "Asset_Type__c" => $assetType,
            "Asset_Sub_Type__c" => $subAssetType,
            "Has_Asset_and_or_do_they_know_Vendor__c" => "",
            "Vehicle_Year__c" => "",
            'Vehicle_Make__c' => $attributes['make'],
            'Vehicle_Model__c' => $attributes['model'],
            'Purchase_Price__c' => $attributes['purchase-price'],
            'Vehicle_Variant__c' => $attributes['variant'],
            'Cash_Deposit__c' => $attributes['cash-deposit'],
            'Trade_in_Amount__c' => $attributes['trade-in-amount'],
            'Trade_In_Description__c' => $attributes['trade-in-description'],
            'Payout_Amount__c' => $attributes['payout-amount'],
            'Payout_To__c' => $attributes['payout-to'],
            'Required_Loan_Amount__c' => $attributes['required-loan-amount'],
            'Description__c' => $attributes['description'],
            'Condition__c' => $attributes['condition'],
            'Year_Of_Manufacture__c' => $attributes['year-of-manufacture'],
            'Vehicle_VIN__c' => $attributes['vin'],
            'HIN__c' => $attributes['hin'],
            'Serial_Number__c' => $attributes['serial-number'],
            'Engine_Number__c' => $attributes['engine-number'],
            'Registration_Number__c' => $attributes['registration-number'],
            'Registration_State__c' => $attributes['registration-state'],
            'Vehicle_NVIC__c' => $attributes['nvic'],
            'Vehicle_Transmission__c' => $attributes['transmission'],
            'Vehicle_Fuel_Type__c' => $attributes['fuel-type'],
            'Vehicle_Body_Type__c' => $attributes['body-type'],
            'Vehicle_Colour__c' => $attributes['colour'],
            'Vehicle_Odometer_Reading__c' => $attributes['odometer'],
            'Hours__c' => $attributes['hours']
        ];
    }

}

?>