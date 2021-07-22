<?php

namespace App\Nodifi\Mapping\Salesforce\Lists;


use App\Http\Helpers\LeadRelatedDataHelpers as Helpers;
use Symfony\Component\Console\Helper\Helper;

use App\Nodifi\Mapping\Salesforce\ApplicationData;

class AssetList
{
 
    public function getList($role_list)
    {
        $resources = ApplicationData::$resources;
        $assets = ($resources['assets']) ?? null;
        $levin = ApplicationData::$levin;
        
        $address_list = ApplicationData::$address_list;
        
        if (is_array($assets)) {

            $count=0;
            $sf_address_id = "";
            $fo_resource = ['expenses','liabilities','incomes'];
            
            foreach ($assets as $key => $value) {

                unset($accounts);
                $attributes = $value['attributes'];
                $relationships = $value['relationships'];
                
                if( !empty($relationships['businesses']['data']) || !empty($relationships['people']['data'])) {
                    $related_kind = $relationships['kind']['data']['id'];
                    list($parent_kind, $child_kind) = Helpers::getParentChildKind('Asset', $related_kind);
                    $mostParent = Helpers::getMostParentKindName('Asset', $related_kind);
                    list($asset_type, $sub_asset_type) = Helpers::getAssetSubAssetType($parent_kind, $child_kind, $mostParent);
                    $accounts[] = array($relationships['businesses']['data'], $relationships['people']['data']);

                    // get related address
                    if (!empty($relationships['address']['data'])) {
                        $address_id = $relationships['address']['data']['id'];

                        $sf_address_id = Helpers::getRelatedAddress($address_id, $address_list);
                    }
                    

                    $asset_list[$value['id']] = [
                        "attributes" => [
                            "type" => "Asset1__c"
                        ],
                        "relationships"                 =>      Helpers::getRelFoLinks($relationships,$fo_resource),
                        "Asset_External_ID__c"          =>      "levin-$levin-Asset1__c-$count",
                        "RecordTypeId"                  =>      Helpers::getRecordTypeId('Asset1__c', $mostParent),
                        "Application1__c"               =>      "levin-$levin-Application__c-0",
                        "Address__c"                    =>      $sf_address_id,
                        "Asset_Type__c"                 =>      $asset_type,
                        "Sub_Asset_Type__c"             =>      $sub_asset_type,
                        "Asset_Description__c"          =>      @$attributes['asset-description'] ?: $attributes['description-other'],
                        "Asset_Value__c"                =>      $attributes['asset-value'],
                        "Bank_Account_Name__c"          =>      $attributes['bank-account-name'],
                        "Bank_Account_Number__c"        =>      $attributes['bank-account-number'],
                        "Being_Refinanced__c"           =>      Helpers::transformYesNo($attributes['being-refinanced']),
                        "Being_Sold_Traded__c"          =>      Helpers::transformYesNo($attributes['being-sold-traded']),
                        "Bsb_Number__c"                 =>      $attributes['bsb-number'],
                        "Covered_by_Insurance__c"       =>      ($attributes['covered-by-insurance'] == "Yes") ? true : false,
                        // "Description_Other__c"       =>      $attributes['description-other'],
                        "Financial_Institution__c"      =>      $attributes['financial-institution'],
                        "Make__c"                       =>      $attributes['make'],
                        "Model__c"                      =>      $attributes['model'],
                        "Other_Institution__c"          =>      $attributes['other-institution'],
                        "Year_of_Manufacture__c"        =>      $attributes['year-of-manufacture'],
                        "h_FO_Share_Role_IDs__c"        =>      Helpers::getRoleBelongsToFO($accounts, $role_list),
                        "h_Auto_Create_FO_Share__c"     =>      true
                    ];
                    
                    $count++;
                }                
                
            }

            return $asset_list;

        }
        
        return null;
    

    }


}

?>