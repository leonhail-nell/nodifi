<?php

namespace App\Traits\Leads;
use App\Http\Helpers\LeadRelatedDataHelpers as Helpers;


trait RoleAddressList
{

    public function getRoleAddressList($occupancies, $address_list, $role_list, $levin)
    {
        $count = 0;
        $sf_address_id = "";
        $role = "";
        foreach ($occupancies as $key => $value) {

            unset($accounts);
            $attributes = $value['attributes'];
            $relationships = $value['relationships'];

            if (!empty($relationships['person']['data']) ) {
                $accounts[] = array($relationships['person']['data']);
                $role = Helpers::getRoleBelongsToFO($accounts, $role_list);
                
            }
           
            if (!empty($relationships['address']['data'])) {
                $address_id = $relationships['address']['data']['id'];

                $sf_address_id = Helpers::getRelatedAddress($address_id, $address_list);
            }

            $role_address_list[] = [
                "attributes" => [
                    "type" => "Role_Address__c"
                ],
                "Role__c"                   =>        $role ,
                "Application__c"            =>       "levin-$levin-Application__c-0",
                "Address__c"                =>        $sf_address_id,
                "Active_Address__c"         =>        $attributes['occupancy-situation'],
                "Residential_Situation__c"  =>        $attributes['residential-situation'],
                "RecordTypeId"              =>        Helpers::getRecordTypeId('Role_Address__c', 'Full Address'),
                "Start_Date__c"             =>        $attributes['start-date'],
                "End_Date__c"               =>        $attributes['end-date'],

            ];

            $count++;

        }

        return $role_address_list;
    }
}


?>