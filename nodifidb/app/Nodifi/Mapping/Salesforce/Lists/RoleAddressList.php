<?php

namespace App\Nodifi\Mapping\Salesforce\Lists;

use App\Http\Helpers\LeadRelatedDataHelpers as Helpers;

use App\Nodifi\Mapping\Salesforce\ApplicationData;

class RoleAddressList
{
    private $levin;
    
    public function getList($role_list)
    {

        $this->levin = ApplicationData::$levin;
        $resources = ApplicationData::$resources;
        $businesses = $resources['accounts'];
        $occupancies = isset($resources['occupancies']) ?  $resources['occupancies'] : null;
        $address_list = ApplicationData::$address_list;
        
        $count = 0;
        $sf_address = "";
        $role = "";
        $role_address_list = [];

        if(is_array($occupancies)){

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
                
                if($role!=null)
                    array_push($role_address_list,$this->getRoleAddressMapping($role, $sf_address, $attributes));
            
                $count++;

            }

        }

        $role_address_business_list = $this->getBusinessRoleMapping($businesses, $address_list, $role_list);
        $role_address_list =  array_merge($role_address_list, $role_address_business_list);

        return $role_address_list;
    }

    private function getBusinessRoleMapping($businesses, $address_list, $role_list)
    {

        $role = "";
        $role_address_business_list = array();
        $sf_address = "";
        
        foreach ( (array) $businesses as $key => $val) {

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
                            
                            if($role!=null)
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