<?php

namespace App\Traits\Leads;

use App\Http\Helpers\LeadRelatedDataHelpers as Helpers;

trait PurchaseList
{
    private $resource = "Purchase";
    private $object = "Purchase__c";
    private $purchases, $levin;

    private function getPurchaseList($purchases, $levin)
    {
        $this->purchases = $purchases;
        $this->levin = $levin;
        
        $mapping = $this->getPurchaseMapping();
        
        // $recordType = Helpers::getRecordTypeMapping('Agricultural Machinery');
        
        $list[] = array_map(function($purchase) use (&$mapping){
            
            $kind = $purchase['relationships']['kind']['data']['id'];
            $assetType = (Helpers::getKindName($this->resource, $kind)['parent']) ?? Helpers::getKindName($this->resource, $kind);
            $subAssetType = (Helpers::getKindName($this->resource, $kind)['child']) ?? "";
            $recordType = Helpers::getRecordTypeMapping($this->object,$assetType,$subAssetType);
                
            $mapping['Asset_Type__c'] = $assetType;
            $mapping['Asset_Sub_Type__c'] = $subAssetType;
            $mapping['RecordTypeId'] = $recordType;
            $mapping['Vehicle_Make__c'] = $purchase['attributes']['make'];
            $mapping['Vehicle_Model__c'] = $purchase['attributes']['model'];
            $mapping['Purchase_Price__c'] = $purchase['attributes']['purchase-price'];
            $mapping['Vehicle_Variant__c'] = $purchase['attributes']['variant'];
            $mapping['Cash_Deposit__c'] = $purchase['attributes']['cash-deposit'];
            $mapping['Trade_in_Amount__c'] = $purchase['attributes']['trade-in-amount'];
            $mapping['Trade_In_Description__c'] = $purchase['attributes']['trade-in-description'];
            $mapping['Payout_Amount__c'] = $purchase['attributes']['payout-amount'];
            $mapping['Payout_To__c'] = $purchase['attributes']['payout-to'];
            $mapping['Required_Loan_Amount__c'] = $purchase['attributes']['required-loan-amount'];
            
            return $mapping;
        
        }, $purchases);
        
        return $list;
        
    }

    private function getPurchaseMapping()
    {
        return [
            "Id" => "0",
            "Asset_Type__c" => "",
            "Asset_Sub_Type__c" => "",
            "Has_Asset_and_or_do_they_know_Vendor__c" => "",
            "Vehicle_Year__c" => "",
            "Vehicle_Make__c" => "",
            "Vehicle_Model__c" => "",
            "Purchase_Price__c" => "",
            "Vehicle_Variant__c" => "",
            "Cash_Deposit__c" => 0,
            "Trade_in_Amount__c" => 0,
            "Trade_In_Description__c" => "",
            "Payout_Amount__c" => 0,
            "Payout_To__c" => "",
            "Required_Loan_Amount__c" => 0,
            "RecordTypeId" => "",
            "Application__c" => "levin-".$this->levin."-Application__c-0"
        ];
    }

}

?>