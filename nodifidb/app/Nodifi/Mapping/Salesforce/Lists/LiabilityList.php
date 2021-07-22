<?php

namespace App\Nodifi\Mapping\Salesforce\Lists;

use App\Http\Helpers\BoxHelpers;
use App\Http\Helpers\LeadRelatedDataHelpers as Helpers;

use App\Nodifi\Mapping\Salesforce\ApplicationData;

class LiabilityList
{

    public function getList($role_list)
    {
        
        $levin = ApplicationData::$levin;
        $resources = ApplicationData::$resources;
        $liabilities = (isset($resources['liabilities'])) ? $resources['liabilities'] : null;
        
        if (is_array($liabilities)) {

            $count=0;
            $fo_resource = ['assets','expenses','incomes'];

            foreach ($liabilities as $key => $value) {

                unset($accounts);
                $attributes = $value['attributes'];
                $relationships = $value['relationships'];
                $related_kind = $relationships['kind']['data']['id'];
                
                if( !empty($relationships['businesses']['data']) || !empty($relationships['people']['data'])) {
            
                    list($parent_kind, $child_kind) = Helpers::getParentChildKind('Liability', $related_kind);
                    $mostParent = Helpers::getMostParentKindName('Asset', $related_kind);
                    list($asset_type, $sub_asset_type) = Helpers::getAssetSubAssetType($parent_kind, $child_kind, $mostParent);
                    
                    $accounts[] = array($relationships['businesses']['data'], $relationships['people']['data']);

                    $liability_list[$value['id']] = [
                        
                        "attributes" => [
                            "type" => "Liability1__c"
                        ],
                        "relationships"                 =>          Helpers::getRelFoLinks($relationships,$fo_resource),
                        "Liability_External_ID__c"      =>          "levin-$levin-Liability1__c-$count",
                        "RecordTypeId"                  =>          Helpers::getRecordTypeId('Liability1__c', $parent_kind),
                        "Liability_Type__c"             =>          $child_kind,
                        "Description_Other__c"          =>          $attributes['description-other'],
                        "Description__c"                =>          $attributes['liability-description'],
                        "Financial_Institution__c"      =>          $attributes['financial-institution'],
                        "Other_Institution__c"          =>          $attributes['other-institution'],
                        "Amount_Owing__c"               =>          $attributes['amount-owing'],
                        "To_Be_Paid_Out__c"             =>          ($attributes['to-be-paid-out'] == 'Yes') ? true : false,
                        "Loan_Account_Number__c"        =>          $attributes['loan-account-number'],
                        "Amount_Financed__c"            =>          $attributes['amount-financed'],
                        "Mortgage_Structure__c"         =>          $attributes['mortgage-structure'],
                        "Credit_Limit__c"               =>          $attributes['credit-limit'],
                        "Interest_Rate__c"              =>          $attributes['interest-rate'],
                        "End_Date__c"                   =>          $attributes['end-date'],
                        "h_FO_Share_Role_IDs__c"        =>          Helpers::getRoleBelongsToFO($accounts, $role_list),
                        "Application1__c"               =>          "levin-$levin-Application__c-0",
                        "h_Auto_Create_FO_Share__c"     =>          true,

                    ];

                    $count++;
                }

            }

            return $liability_list;

        }
    

    }


}


?>