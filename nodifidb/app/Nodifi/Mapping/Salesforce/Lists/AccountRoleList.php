<?php

namespace App\Nodifi\Mapping\Salesforce\Lists;

use App\Http\Helpers\LeadRelatedDataHelpers as Helpers;
use App\Http\Controllers\SalesforceDataController;

use App\Nodifi\Mapping\Salesforce\ApplicationData;

class AccountRoleList
{
    private $accounts, $parts, $partition, $levin, $loan_type, $primary_role, $occupancies, $residential_situation;

    public function getList()
    {
        
        $resources = ApplicationData::$resources;
        $channel = Helpers::getChannel();
        $partition = Helpers::getPartition($channel);
        $this->levin = ApplicationData::$levin;
        
        $this->accounts = $resources['accounts'];
        $this->parts = $resources['parts'];
        $this->partition = $partition;
        $this->loan_type = Helpers::getLoanType($resources['loans']);
        $this->primary_role = Helpers::getPrimaryRole($resources['calculations'], $resources['accounts']);
        $this->occupancies = ($resources['occupancies']) ?? null;
        
        if(isset($resources['people'])){
            $primary_person = Helpers::getLeadPrimaryPerson($resources['calculations'], $resources['people']);
            $this->primary_person = $primary_person['id'];
        } else {
            $this->primary_person = null;
        }
        
        
        $addresses = ($resources['addresses']) ?? null;
        
        list($current_address, $current_occupancy) = Helpers::getCurrentOccupancy($this->occupancies, $addresses, $this->primary_person);
        
        $this->residential_situation = ($current_occupancy!=null) ? $current_occupancy['residential-situation'] : null;
        


        $count = 0;
        $parent_part = null;
        $role_count = 0;

        foreach ($this->accounts as $key => $value) {


            $attributes = $value['attributes'];
            $relationships = $value['relationships'];

            if ($value['type'] == 'people') {
                
                if(!empty($relationships['parent-parts']['data'])){
                    $accountList[] = $this->getAccountPeopleMapping($attributes, $relationships, $count);
                  
                    $y = 1;
                    $part_key = 0;
                    while($y <= count($relationships['parent-parts']['data']) ) {
                        
                        $parent_part = $relationships['parent-parts']['data'][$part_key]['id'];
                        
                        $roleList[] = $this->getRolePeopleMapping($value['id'],$attributes, $role_count, $count, $parent_part);

                        $role_count++;
                        $part_key++;
                        
                        $y++; 
                    }
                }

            }else{
                // //businesses
                
                if(!empty($relationships['parent-parts']['data'])){
                    $accountList[] = $this->getAccountBusinessMapping($attributes, $relationships, $count);
                 
                    $y = 1;
                    $part_key = 0;
                    while ($y <= count($relationships['parent-parts']['data'])) {
                        
                        $parent_part = $relationships['parent-parts']['data'][$part_key]['id'];
                        $child_part = $relationships['child-parts']['data'];
                        $kind = $relationships['kind']['data']['id'];

                        $roleList[] = $this->getRoleBusinessMapping($value['id'], $attributes, $role_count, $count, $parent_part, $child_part, $kind);

                        $role_count++;
                        $part_key++;
                        
                        $y++;
                    }
                }
            }   

            $count++;

        }

        return [$accountList, $roleList];

    }

    private function getRoleType($parent_part)
    {
        $key = array_search($parent_part, array_column($this->parts, 'id'));

        return $this->parts[$key]['relationships']['kind']['data']['id'];
    }

    private function getAccountPeopleMapping($attributes, $relationships, $count)
    {
        $related_kind = $relationships['kind']['data']['id'];
        $account_type = Helpers::getKindName('Person', $related_kind);

        return [
            "attributes" => [
                "type" => "Account"
            ],
            "Account_External_Id__c"            =>      "levin-$this->levin-Account-$count",
            // "Name"                              =>      $attributes['first-name'] . ' ' . $attributes['last-name'],
            "RecordTypeId"                      =>      Helpers::getRecordTypeId('Account', 'nm: ' . $account_type),
            "Gender1__pc"                       =>      $attributes['gender'],
            "Partition__c"                      =>      $this->partition,
            "FirstName"                         =>      $attributes['first-name'],
            "MiddleName"                        =>      $attributes['middle-name'],
            "LastName"                          =>      $attributes['last-name'],
            "PersonBirthdate"                   =>      $attributes['date-of-birth'],
            "PersonEmail"                       =>      $attributes['email'],
        ];
    }

    private function getAccountBusinessMapping($attributes, $relationships, $count)
    {
        $related_kind = $relationships['kind']['data']['id'];
        $account_type = Helpers::getKindName('Business', $related_kind);
        $salesforce = new SalesforceDataController();

        return [
            "attributes" => [
                "type" => "Account"
            ],
            "Account_External_Id__c"            =>      "levin-$this->levin-Account-$count",
            "Name"                              =>      $attributes['business-legal-name'],
            "RecordTypeId"                      =>      Helpers::getRecordTypeId('Account', 'nm: ' . $account_type),
            "Business_Legal_Name__c"            =>      $attributes['business-legal-name'],
            "ABN__c"                            =>      $attributes['abn-number'],
            "ACN__c"                            =>      $attributes['acn-number'],
            "Registered_Business_Name__c"       =>      $attributes['registered-business-name'],
            "Nature_of_Business__c"             =>      $attributes['nature-of-business'],
            "Date_Registered_ABN__c"            =>      $attributes['date-registered-abn'],
            "Date_Registered_GST__c"            =>      $attributes['date-registered-gst'],
            "GST_Registered__c"                 =>      ($attributes['gst-registered'] == 'Yes') ? true : false

        ];
    }

    private function getRolePeopleMapping($id, $attributes, $role_count, $count, $parent_part)
    {
        $related_kind = $this->getRoleType($parent_part);
        $role_type = Helpers::getKindName('Part', $related_kind);
        date_default_timezone_set('Australia/Adelaide');
        // $visa_expiry_date =  (!empty($attributes['visa-expiry-date'])) ? date('Y-m-d\TH:i:sP', strtotime($attributes['visa-expiry-date'])) : null;
        $visa_expiry_date =  (!empty($attributes['visa-expiry-date'])) ? date('Y-m-d', strtotime($attributes['visa-expiry-date'])) : null;
        

        return [
            "attributes" => [
                "type" => "Role__c"
            ],
            "id"                                    =>          $id,
            "Role_External_Id__c"                   =>          "levin-$this->levin-Role__c-$role_count",
            "Application__c"                        =>          "levin-$this->levin-Application__c-0",
            "RecordTypeId"                          =>          Helpers::getPeopleRoleRecordType($role_type),
            "Account__c"                            =>          "levin-$this->levin-Account-$count",
            "Role_Type__c"                          =>          Helpers::getRoleType($role_type, $this->primary_role, $id),
            "Application__c"                        =>          "levin-$this->levin-Application__c-0",
            "Mobile_Phone__c"                       =>          $attributes['mobile-phone'],
            "Other_Phone__c"                        =>          $attributes['other-phone'],
            "Email__c"                              =>          $attributes['email'],
            "Marital_Status__c"                     =>          $attributes['marital-status'],
            "Number_of_Dependants__c"               =>          Helpers::defaultZero($attributes['number-of-dependants']),
            "Age_of_Dependants__c"                  =>          $attributes['age-of-dependants'],
            "Partition__c"                          =>          $this->partition,
            "Credit_Status__c"                      =>          $attributes['credit-status'],
            "Primary_Country_of_Citizenship__c"     =>          $attributes['primary-country-of-citizenship'],
            "Secondary_Country_of_Citizenship__c"   =>          $attributes['secondary-country-of-citizenship'],
            "Previous_Bankrupt__c"                  =>          $attributes['previous-bankrupt'],
            "Bankruptcy_Status__c"                  =>          $attributes['bankruptcy-status'],
            "Bankruptcy_Declared_Date__c"           =>          $attributes['bankruptcy-declared-date'],
            "Bankruptcy_Discharge_Date__c"          =>          $attributes['bankruptcy-discharge-date'],
            "Medicare_Number__c"                    =>          $attributes['medicare-number'],
            "Drivers_Licence_Number__c"             =>          $attributes['drivers-licence-number'],
            "Drivers_Licence_State__c"              =>          $attributes['drivers-licence-state'],
            "Drivers_Licence_Card_Number__c"        =>          $attributes['drivers-licence-card-number'],
            "Drivers_Licence_Expiry__c"             =>          $attributes['drivers-licence-expiry'],
            "Passport_No__c"                        =>          $attributes['passport-number'],
            "Residential_Situation__c"              =>          $this->residential_situation,
            "Visa_Sub_Class__c"                     =>          Helpers::getVisa($attributes['visa']),
            "Visa_Expiry_Date__c"                   =>          $visa_expiry_date,
            "Primary_Contact_for_Application__c"    =>          ($this->primary_person == $id) ? true : false
        ];
    }

    private function getRoleBusinessMapping($id, $attributes, $role_count, $count, $parent_part, $child_part, $kind)
    {
        $related_kind = $this->getRoleType($parent_part);
        $role_type = Helpers::getKindName('Part', $related_kind);
        $business_type = Helpers::getKindName('Business', $kind);
        
        return [
            "attributes" => [
                "type" => "Role__c"
            ],
            "id"                                    =>      $id,
            "Role_External_Id__c"                   =>      "levin-$this->levin-Role__c-$role_count",
            "RecordTypeId"                          =>      Helpers::getBusinessRoleRecordType($role_type, $business_type, $child_part),
            "Account__c"                            =>      "levin-$this->levin-Account-$count",
            "Role_Type__c"                          =>      Helpers::getRoleType($role_type, $this->primary_role, $id),
            "Application__c"                        =>      "levin-$this->levin-Application__c-0",
            "Business_Legal_Name__c"                =>      $attributes['business-legal-name'],
            "Business_ABN__c"                       =>      $attributes['abn-number'],
            "Business_ACN__c"                       =>      $attributes['acn-number'],
            "Phone__c"                              =>      $attributes['business-phone-number'],
            "Registered_Business_Name__c"           =>      $attributes['registered-business-name'],
            "Deposit_Available__c"                  =>      $attributes['deposit-available'],
            "Last_Income_Tax_Return_Available__c"   =>      $attributes['last-tax-return-available'],
            "Cash_Flow_Forecast_Available__c"       =>      $attributes['cash-flow-forecast-available'],
            "Nature_of_Business1__c"                =>      $attributes['nature-of-business'],
            "Date_Registered_ABN__c"                =>      $attributes['date-registered-abn'],
            "Date_Registered_GST__c"                =>      $attributes['date-registered-gst'],

        ];
    }

}

?>