<?php

namespace App\Traits\Leads;
use App\Http\Helpers\LeadRelatedDataHelpers;


trait AccountRoleList
{
    private $accounts, $parts, $partition, $levin;

    private function getAccountRoleList($accounts, $parts, $partition, $levin)
    {
        $this->accounts = $accounts;
        $this->parts = $parts;
        $this->partition = $partition;
        $this->levin = $levin;

        $count = 0;
        $parent_part = null;
        $role_count = 0;

        foreach ($this->accounts as $key => $value) {


            $attributes = $value['attributes'];
            $relationships = $value['relationships'];

            if ($value['type'] == 'people') {

                // echo $value['id'];
                // echo "<br>";

                //people
                $accountList[] = $this->getAccountPeopleMapping($attributes, $relationships, $count);

                // echo "<br>";
                // echo "role count => " . count($relationships['parent-parts']['data']);
                // // dd($relationships['parent-parts']['data'][1]['id']);
                // echo "<br>";
              
                $y = 1;
                $part_key = 0;
                while($y <= count($relationships['parent-parts']['data']) ) {

                    $parent_part = $relationships['parent-parts']['data'][$part_key]['id'];

                    $roleList[] = $this->getRolePeopleMapping($value['id'],$attributes, $role_count, $count, $parent_part);

                    $role_count++;

                    $part_key++;
                    $y++; 
                }

            }else{

                // echo $value['id']; echo "<br>";

                // //businesses
                $accountList[] = $this->getAccountBusinessMapping($attributes, $relationships, $count);
             
                $y = 1;
                $part_key = 0;
                while ($y <= count($relationships['parent-parts']['data'])) {

                    $parent_part = $relationships['parent-parts']['data'][$part_key]['id'];

                    $roleList[] = $this->getRoleBusinessMapping($value['id'], $attributes, $role_count, $count, $parent_part);

                    $role_count++;
                    $part_key++;
                    $y++;
                }
            }   

            $count++;

        } // end of foreach

        return ['accountList' => $accountList, 'roleList' => $roleList];

    }

    private function getRoleType($parent_part)
    {
        $key = array_search($parent_part, array_column($this->parts, 'id'));

        return $this->parts[$key]['relationships']['kind']['data']['id'];
    }

    private function getAccountPeopleMapping($attributes, $relationships, $count)
    {
        $related_kind = $relationships['kind']['data']['id'];
        //echo  $related_kind; echo "<br>";
        $account_type = LeadRelatedDataHelpers::getKindName('Person', $related_kind);

        return [
            "Account_External_Id__c" => "levin-$this->levin-Account-$count",
            "Name" => $attributes['first-name'] . ' ' . $attributes['last-name'],
            "RecordTypeId" => $account_type,
            "Gender1__pc" => $attributes['gender'],
            "Partition__c" => $this->partition, // hardcoded for the mean time
            "FirstName" => $attributes['first-name'],
            "MiddleName" => $attributes['middle-name'],
            "LastName" => $attributes['last-name'],
            "PersonBirthdate" => $attributes['date-of-birth'],
            "Age_of_Dependants__c" => $attributes['age-of-dependants'],
            "PersonEmail" =>  $attributes['email'],
        ];
    }

    private function getAccountBusinessMapping($attributes, $relationships, $count)
    {
        $related_kind = $relationships['kind']['data']['id'];
        $account_type = LeadRelatedDataHelpers::getKindName('Business', $related_kind);

        return [

            "Account_External_Id__c" => "levin-$this->levin-Account-$count",
            "Name" => $attributes['business-legal-name'],
            "RecordTypeId" => $account_type,
            "Business_Legal_Name__c" => $attributes['business-legal-name'],
            "ABN__c" => $attributes['abn-number'],
            "ACN__c" => $attributes['acn-number'],
            "Business_name__c" => $attributes['registered-business-name'],
            "Nature_of_Business__c" => $attributes['nature-of-business'],
            "Date_Registered_ABN__c" => $attributes['date-registered-abn'],
            "Date_Registered_GST__c" => $attributes['date-registered-gst'],
            "GST_Registered__c" => $attributes['gst-registered'], // check if need to tranform the value

        ];
    }

    private function getRolePeopleMapping($id, $attributes, $role_count, $count, $parent_part)
    {
        $related_kind = $this->getRoleType($parent_part);
        $role_type = LeadRelatedDataHelpers::getKindName('Part', $related_kind);

        return [

            "id" => $id,
            "Role_External_Id__c" => "levin-$this->levin-Role__c-$role_count",
            "RecordTypeId" =>  $this->getRoleType($parent_part),
            "Account__c" => "levin-$this->levin-Account-$count",
            "Role_Type__c" => $role_type,
            "Mobile_Phone__c" =>  $attributes['mobile-phone'],
            "Marital_Status__c" => $attributes['marital-status'],
            "Number_of_Dependants__c" => $attributes['number-of-dependants'],
            "Partition__c" => $this->partition,
            "Credit_Status__c" => $attributes['credit-status'],
            "Application__c" => "levin-$this->levin-Application__c-0",
            "Primary_Country_of_Citizenship__c" => $attributes['primary-country-of-citizenship'],
            "Previous_Bankrupt__c" => $attributes['previous-bankrupt'],
            "Email__c" => $attributes['email'],

        ];
    }

    private function getRoleBusinessMapping($id, $attributes, $role_count, $count, $parent_part)
    {
        $related_kind = $this->getRoleType($parent_part);
        $role_type = LeadRelatedDataHelpers::getKindName('Part', $related_kind);

        return [

            "id" => $id,
            "Role_External_Id__c" => "levin-$this->levin-Role__c-$role_count",
            "RecordTypeId" => $role_type,
            "Account__c" => "levin-$this->levin-Account-$count",
            "Role_Type__c" => $role_type,
            "Business_Legal_Name__c" => $attributes['business-legal-name'],
            "Business_ABN__c" => $attributes['abn-number'],
            "Business_ACN__c" => $attributes['acn-number'],
            "Phone__c" => $attributes['business-phone-number'], // 
            "Registered_Business_Name__c" => $attributes['registered-business-name'],
            "Nature_of_Business__c" => $attributes['nature-of-business'],
            "Date_Registered_ABN__c" => $attributes['date-registered-abn'],
            "Date_Registered_GST__c" => $attributes['date-registered-gst'],

        ];
    }


}

?>