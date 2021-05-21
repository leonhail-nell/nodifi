<?php

namespace App\Nodifi\Mapping\Salesforce\Lists;

use App\Http\Helpers\LeadRelatedDataHelpers as Helpers;

use App\Nodifi\Mapping\Salesforce\ApplicationData;

class PurchaseList
{
    private $resource, $object, $levin;

    public function getList()
    {
        $this->resource = "Purchase";
        $this->sf_object = "Purchase__c";
        $this->levin = ApplicationData::$levin;
        $resources = ApplicationData::$resources;
        $purchases = isset($resources['purchases']) ? $resources['purchases'] : null;

        if (is_array($purchases)) {

            return array_map(function ($purchase) {

                $kind       = $purchase['relationships']['kind']['data']['id'];
                $attributes = $purchase['attributes'];

                return $this->getPurchaseMapping($attributes, $kind);
            }, $resources['purchases']);
        }
        
    }

    private function getPurchaseMapping($attributes, $kind)
    {
        
        $is_child = true;
        
        list($assetType, $subAssetType) = Helpers::getParentChildKind($this->resource, $kind);
        
        $recordType = Helpers::getRecordTypeId($this->sf_object,$assetType,$subAssetType);
        
        return [
            "attributes" => [
                "type" => "Purchase__c"
            ],
            "Id" => "0",
            "RecordTypeId"                              =>          $recordType,
            "Application__c"                            =>          "levin-".$this->levin."-Application__c-0",
            "Asset_Type__c"                             =>          $assetType,
            "Asset_Sub_Type__c"                         =>          $subAssetType,
            "Has_Asset_and_or_do_they_know_Vendor__c"   =>          "",
            "Vehicle_Year__c"                           =>          $attributes['year-of-manufacture'],
            'Vehicle_Make__c'                           =>          $attributes['make'],
            'Vehicle_Model__c'                          =>          $attributes['model'],
            'Purchase_Price__c'                         =>          $attributes['purchase-price'],
            'Vehicle_Variant__c'                        =>          $attributes['variant'],
            'Cash_Deposit__c'                           =>          Helpers::defaultZero($attributes['cash-deposit']),
            'Trade_in_Amount__c'                        =>          Helpers::defaultZero($attributes['trade-in-amount']),
            'Trade_In_Description__c'                   =>          $attributes['trade-in-description'],
            'Payout_Amount__c'                          =>          Helpers::defaultZero($attributes['payout-amount']),
            'Payout_To__c'                              =>          $attributes['payout-to'],
            'Required_Loan_Amount__c'                   =>          Helpers::defaultZero($attributes['required-loan-amount']),
            'Description__c'                            =>          $attributes['description'],
            'Condition__c'                              =>          $attributes['condition'],
            'Year_Of_Manufacture__c'                    =>          $attributes['year-of-manufacture'],
            'Vehicle_VIN__c'                            =>          $attributes['vin'],
            'HIN__c'                                    =>          $attributes['hin'],
            'Serial_Number__c'                          =>          $attributes['serial-number'],
            'Engine_Number__c'                          =>          $attributes['engine-number'],
            'Registration_Number__c'                    =>          $attributes['registration-number'],
            'Registration_State__c'                     =>          $attributes['registration-state'],
            'Vehicle_NVIC__c'                           =>          $attributes['nvic'],
            'Vehicle_Transmission__c'                   =>          $attributes['transmission'],
            'Vehicle_Fuel_Type__c'                      =>          $attributes['fuel-type'],
            'Vehicle_Body_Type__c'                      =>          $attributes['body-type'],
            'Vehicle_Colour__c'                         =>          $attributes['colour'],
            'Vehicle_Odometer_Reading__c'               =>          $attributes['odometer'],
            'Hours__c'                                  =>          $attributes['hours']
        ];
    }

}

?>