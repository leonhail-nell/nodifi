<?php

namespace App\Traits\Leads;

use App\Http\Helpers\BoxHelpers;
use App\Http\Helpers\LeadRelatedDataHelpers as Helpers;

trait AssetList
{
    private $role_list;

    public function getAssetList($assets, $role_list, $partition, $levin)
    {
        if (is_array($assets)) {

            $count=0;

            foreach ($assets as $key => $value) {

                unset($accounts);
                $attributes = $value['attributes'];
                $relationships = $value['relationships'];
                $related_kind = $relationships['kind']['data']['id'];
                list($parent_kind, $child_kind) = Helpers::getParentChildKind('Asset', $related_kind);
                $mostParent = Helpers::getMostParentKindName('Asset', $related_kind);
                $accounts[] = array($relationships['businesses']['data'], $relationships['people']['data']);

                // list($parent, $child) = Helpers::getParentChildKind('Asset', '10-19');
                // dd($parent, $child);
                

                $asset_list[] = [

                    "RecordTypeId" =>  Helpers::getRecordTypeId('Asset1__c', $mostParent),
                    "Application1__c" =>  "levin-$levin-Application__c-0",
                    "Asset_Type__c" =>  $parent_kind,
                    "Sub_Asset_Type__c" => $child_kind,
                    "Asset_Description__c" =>  $attributes['asset-description'],
                    "Asset_Value__c" =>  $attributes['asset-value'],
                    "Bank_Account_Name__c" =>  $attributes['bank-account-name'],
                    "Bank_Account_Number__c" =>  $attributes['bank-account-number'],
                    "Being_Refinanced__c" =>  Helpers::transformYesNo($attributes['being-refinanced']),
                    "Being_Sold_Traded__c" =>  Helpers::transformYesNo($attributes['being-sold-traded']),
                    "Bsb_Number__c" =>  $attributes['bsb-number'],
                    "Covered_by_Insurance__c" =>  $attributes['covered-by-insurance'],
                    "Description_Other__c" =>  $attributes['description-other'],
                    "Financial_Institution__c" =>  $attributes['financial-institution'],
                    "Make__c" =>  $attributes['make'],
                    "Model__c" => $attributes['model'],
                    "Other_Institution__c" => $attributes['other-institution'],
                    "Year_of_Manufacture__c" => $attributes['year-of-manufacture'],
                    "h_FO_Share_Role_IDs__c" => Helpers::getRoleBelongsToFO($accounts, $role_list),
                    "h_Auto_Create_FO_Share__c" =>  true,
                    "Asset_External_ID__c" =>  "levin-1606790157-Asset1__c-0"

                ];

                $count++;

            }

            // dd($asset_list);

            return $asset_list;

        }
    

    }


}

?>