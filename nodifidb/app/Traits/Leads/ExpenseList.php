<?php

namespace App\Traits\Leads;

use App\Http\Helpers\LeadRelatedDataHelpers as Helpers;

trait ExpenseList
{
    private $role_list;

public function getExpenseList($expenses, $role_list, $partition, $levin)
{

    $this->role_list = $role_list;

    $count = 0;

    if (is_array($expenses)) {

        foreach ($expenses as $key => $value) {
        
        unset($accounts);
        $attributes = $value['attributes'];
        $relationships = $value['relationships'];
        $related_kind = $relationships['kind']['data']['id'];
        $related_kind_name = Helpers::getParentChildKind('Expense', $related_kind);
        $accounts[] = array($relationships['businesses']['data'], $relationships['people']['data']);
    
        $expenses_list[] = [

                "Expense_External_ID__c" => "levin-$levin-Expense1__c-$count",
                "RecordTypeId" => "",
                "Expense_Type__c" => $related_kind_name['parent'],
                "Application1__c" => "levin-$levin-Application__c-0",
                "Payment_Frequency__c" => $attributes['payment-frequency'],
                "Lead_Expense_Group__c" => $attributes['expense-group'],
                "Payment_Amount__c" => $attributes['payment-amount'],
                "To_Be_Paid_Out__c" => $attributes['to-be-paid-out'],
                "Financial_Institution__c" => $attributes['financial-institution'],
                "Other_Institution__c" => $attributes['other-institution'],
                "Living_Food_Clothing__c" => $attributes['living-food-and-clothing'],
                "Living_Child_Care_Fees__c" => $attributes['living-child-care-fees'],
                "Living_Transport__c" => $attributes['living-transport'],
                "Living_Family_Maintenance__c" => $attributes['living-family-maintenance'],
                "Living_Utilities_Rates__c" => $attributes['living-utilities-and-rates'],
                "Living_Insurance__c" => $attributes['living-insurance'],
                "Living_Lifestyle__c" => $attributes['living-lifestyle'],
                "Living_Education__c" => $attributes['living-education'],
                "Living_TV_Communications__c" => $attributes['living-tv-and-communications'],
                "Living_Other_Living_Expense__c" => $attributes['living-other-living-expenses'],
                "h_FO_Share_Role_IDs__c" => $this->getRolesHasExpenses($accounts),
                "h_Auto_Create_FO_Share__c" => true,
                
        ];

        $count++;
       
        }

        return $expenses_list;

    }
}



    private function getRolesHasExpenses($accounts)
    {

        //get the role ids
        $ids = [];
        array_walk_recursive($accounts, function ($item, $key) use (&$ids) {
            if ($key === 'id') {
                $ids[] = $item;
            }
        });

        foreach ($this->role_list  as $key => $value) {

            if (in_array($value['id'], $ids, TRUE)) {
                $roles[] = $value['Role_External_Id__c'];
            }
        }

        // change the array to comma dilimited
        $roles = implode('; ', $roles);

        return $roles;
    }



}

?>