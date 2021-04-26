<?php

namespace App\Nodifi\Mapping\Salesforce\Lists;

use App\Http\Helpers\LeadRelatedDataHelpers as Helpers;
use App\Nodifi\Mapping\Salesforce\ApplicationToRelatedData;

class ExpenseList extends ApplicationToRelatedData
{

public function getList()
{
    $count = 0;
    $sf_address_id = "";
    $fo_resource = ['assets','liabilities','incomes'];
    
    $levin = time();
    $expenses = $this->resources['expenses'];
    $address_list = Helpers::getAddressList($this->resources['addresses']);
        
    $accountRoleList = new AccountRoleList();
    list($account_list,$role_list) = $accountRoleList->getList();
    
    if (is_array($expenses)) {

        foreach ($expenses as $key => $value) {
        
        unset($accounts);
        $attributes = $value['attributes'];
        $relationships = $value['relationships'];
        $related_kind = $relationships['kind']['data']['id'];
        list($related_kind_name) = Helpers::getParentChildKind('Expense', $related_kind);
        $accounts[] = array($relationships['businesses']['data'], $relationships['people']['data']);

        if (!empty($relationships['address']['data'])) {
            
            $address_id = $relationships['address']['data']['id'];
            $sf_address_id = Helpers::getRelatedAddress($address_id, $address_list);
        }
    
        $expenses_list[$value['id']] = [

                "attributes" => [
                    "type" => "Expense1__c"
                ],
                "relationships"                     =>          Helpers::getRelFoLinks($relationships,$fo_resource),
                "Expense_External_ID__c"            =>          "levin-$levin-Expense1__c-$count",
                "RecordTypeId"                      =>          Helpers::getRecordTypeId('Expense1__c', $related_kind_name),
                "Address__c"                        =>          $sf_address_id,
                "Expense_Type__c"                   =>          $related_kind_name,
                "Application1__c"                   =>          "levin-$levin-Application__c-0",
                "Payment_Frequency__c"              =>          $attributes['payment-frequency'],
                "Lead_Expense_Group__c"             =>          $attributes['expense-group'],
                "Payment_Amount__c"                 =>          $attributes['payment-amount'],
                "To_Be_Paid_Out__c"                 =>          $attributes['to-be-paid-out'],
                "Financial_Institution__c"          =>          $attributes['financial-institution'],
                "Other_Institution__c"              =>          $attributes['other-institution'],
                "Living_Food_Clothing__c"           =>          $attributes['living-food-and-clothing'],
                "Living_Child_Care_Fees__c"         =>          $attributes['living-child-care-fees'],
                "Living_Transport__c"               =>          $attributes['living-transport'],
                "Living_Family_Maintenance__c"      =>          $attributes['living-family-maintenance'],
                "Living_Utilities_Rates__c"         =>          $attributes['living-utilities-and-rates'],
                "Living_Insurance__c"               =>          $attributes['living-insurance'],
                "Living_Lifestyle__c"               =>          $attributes['living-lifestyle'],
                "Living_Education__c"               =>          $attributes['living-education'],
                "Living_TV_Communications__c"       =>          $attributes['living-tv-and-communications'],
                "Living_Other_Living_Expense__c"    =>          $attributes['living-other-living-expenses'],
                "h_FO_Share_Role_IDs__c"            =>          Helpers::getRoleBelongsToFO($accounts, $role_list),
                "h_Auto_Create_FO_Share__c"         =>          true,
                
        ];

        $count++;
       
        }

        return $expenses_list;

    }
}

}

?>