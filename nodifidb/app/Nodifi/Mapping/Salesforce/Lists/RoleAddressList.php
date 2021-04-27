<?php

namespace App\Nodifi\Mapping\Salesforce\Lists;

use App\Http\Helpers\LeadRelatedDataHelpers as Helpers;
use App\Nodifi\Mapping\Salesforce\ApplicationToRelatedData;


class RoleAddressList extends ApplicationToRelatedData
{
    private $levin;
    
    public function getList()
    {

        $this->levin = time();
        $businesses = $this->resources['accounts'];
        $occupancies = $this->resources['occupancies'];
        $addresses = ($this->resources['addresses']) ?? null;
        $address_list = Helpers::getAddressList($addresses);
        
        $accountRoleList = new AccountRoleList();
        list($account_list,$role_list) = $accountRoleList->getList();
        
        
        $count = 0;
        $sf_address = "";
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

                $sf_address = Helpers::getRelatedAddress($address_id, $address_list, 1);
                // echo $address_id; echo "<br>";
            }

            $role_address_list[] = $this->getRoleAddressMapping($role, $sf_address, $attributes);
           
            $count++;

        }

        /*
        *NOTE: THIS METHOD CAN ONLY PROCESS 1 ACCOUNT 1 ADDRESS SO NEED TO CHANGE THIS LOGIC AS ROLE ADDRESS SHOULD BE PER ROLE NOT PER ACCOUNT
        *AND ACCOUNT CAN HAVE MULTIPLE ROLES
        */
        $role_address_business_list = $this->getBusinessRoleMapping($businesses, $address_list, $role_list);
        $role_address_list =  array_merge($role_address_list, $role_address_business_list);

        return $role_address_list;
    }

    private function getBusinessRoleMapping($businesses, $address_list, $role_list)
    {

        $role = "";
        $role_address_business_list = array();
        $sf_address = "";

        foreach ($businesses as $key => $val) {

            $attributes = $val['attributes'];

            if ($val['type'] == 'businesses') {

                //get the related address
                $relationships = $val['relationships'];
                $addreses = $val['relationships']['addresses']['data'];

                if (!empty($addreses)) {

                    $x = 1;
                    $address_key = 0;
                    while ($x <= count($addreses)) {

                        $sf_address = Helpers::getRelatedAddress($addreses[$address_key]['id'], $address_list, 1);

                        if (!empty($val['id'])) {

                            $role = Helpers::getRoleBelongsToFO($val, $role_list);

                            $role_address_business_list[] = $this->getRoleAddressMapping($role, $sf_address, $attributes, 1);
                        }

                        $address_key++;
                        $x++;
                    }
                }
               
            }
        }

        return $role_address_business_list;

    }

    private function getRoleAddressMapping($role, $sf_address, $attributes, $isbusiness = null)
    {

        return [
            "attributes" => [
                "type" => "Role_Address__c"
            ],
            "Role__c"                   =>        $role,
            "Application__c"            =>       "levin-$this->levin-Application__c-0",
            "Address__c"                =>        (is_array($sf_address)) ? $sf_address['sf_address_id'] : null,
            "Active_Address__c"         =>        ($isbusiness) ? null : $attributes['occupancy-situation'],
            "Residential_Situation__c"  =>        ($isbusiness) ? null : $attributes['residential-situation'],
            "RecordTypeId"              =>        Helpers::getRecordTypeId('Role_Address__c', 'Full Address'),
            "Start_Date__c"             =>        ($isbusiness) ? null : $attributes['start-date'],
            "End_Date__c"               =>        ($isbusiness) ? null : $attributes['end-date'],
            "Location__c"               =>        (is_array($sf_address)) ? $sf_address['location'] : null,
        ];
        

    }   
}


?>