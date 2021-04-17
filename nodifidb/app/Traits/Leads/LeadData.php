<?php

namespace App\Traits\Leads;

use App\Http\Controllers\SalesforceDataController;
use App\Http\Helpers\LeadRelatedDataHelpers as Helpers;


trait LeadData
{

    public function getLeadData($accounts, $primary_role, $loans, $purchases, $calculations, $boxes, $current_address, $purchase_list, $addresses, $occupancies)
    {
        $business = array();
        $lead_data = array();
        $count = 1;
        foreach ($accounts as $key => $value) {
            // echo $count; echo "<br>";
            $attributes = $value['attributes'];
            $relationships = $value['relationships'];

            if ($value['type'] == 'people') {

                $lead_data = $this->getLeadPrimaryPersonMapping($attributes, $boxes, $current_address, $purchase_list);
                
                if ($count > 1) {
                   
                    echo "heresadasd";
                    //Map the secondary person
                    $secondary_person = $this->getSecondaryLeadMapping($value['id'], $attributes, $relationships, $occupancies, $addresses);

                    dd($secondary_person);
                    // $lead_data = $primary_person += $secondary_person;

                }

                

            }elseif($value['id'] == $primary_role['id']){

                $business = $this->getLeadBusinessMapping($attributes);

            }

            $count++;

        }

        if (!empty($business)) {
            $lead_data = $lead_data += $business;
        }

        

        dd($lead_data);

        return $lead_data;

    

    }


    public function getLeadBusinessMapping($attributes)
    {

        $salesforce = new SalesforceDataController();
        $abn = $salesforce->insertABN($attributes);

        return [ 
                'ABN__c'                                =>      $abn,
                'ACN__c'                                =>      $attributes['acn-number'],
                'Business_Legal_Name__c'                =>      $attributes['business-legal-name'],
                'Business_Name__c'                      =>      $attributes['registered-business-name'],
                'Cash_Flow_Forecast_Available__c'       =>      $attributes['cash-flow-forecast-available'],
                'Date_Registered_ABN__c'                =>      $attributes['date-registered-abn'],
                'Date_Registered_GST__c'                =>      $attributes['date-registered-gst'],
                'Deposit_Available__c'                  =>      $attributes['deposit-available'],
                'GST_Registered__c'                     =>      $attributes['gst-registered'],
                'Last_Income_Tax_Return_Available__c'   =>      $attributes['last-tax-return-available'],
                'Nature_of_Business__c'                 =>      $attributes['nature-of-business'],

        ];

    }

    public function getLeadPrimaryPersonMapping($attributes, $boxes, $current_address, $purchase_list)
    {

        $primary_loc = "";
        $salesforce = new SalesforceDataController();
        $address = $salesforce->fetchLocation($current_address);
        if ($address) {
           $primary_loc = $address[0]->Id; 
        }

        return [

            'Email'                                     =>      $attributes['email'],
            'FirstName'                                 =>      $attributes['first-name'],
            'LastName'                                  =>      $attributes['last-name'],
            'MiddleName'                                =>      $attributes['middle-name'],
            'MobilePhone'                               =>      $attributes['mobile-phone'],
            'Box_Folder_ID__c'                          =>      $boxes[0]['attributes']['folder'],
            'Primary_Age_of_Dependants__c'              =>      $attributes['age-of-dependants'],
            'Primary_Bankruptcy_Status__c'              =>      $attributes['bankruptcy-status'],
            'Primary_Birthdate__c'                      =>      $attributes['date-of-birth'],
            'Primary_Credit_Status__c'                  =>      $attributes['credit-status'],
            'Primary_Declared_Date__c'                  =>      $attributes['bankruptcy-declared-date'],
            'Primary_Discharge_Date__c'                 =>      $attributes['bankruptcy-discharge-date'],
            'Primary_Location__c'                       =>      $primary_loc,
            'Primary_Gender__c'                         =>      $attributes['gender'],
            'Primary_Marital_Status__c'                 =>      $attributes['marital-status'],
            'Primary_Number_of_Dependants__c'           =>      $attributes['number-of-dependants'],
            'Primary_Previous_Bankrupt__c'              =>      $attributes['previous-bankrupt'],
            'Primary_Primary_Country_of_Citizenship__c' =>      $attributes['primary-country-of-citizenship'],
            'Primary_Secondary_Country_of_Citizen__c'   =>      $attributes['secondary-country-of-citizenship'],
            'Primary_Visa_Expiry_Date__c'               =>      $attributes['visa-expiry-date'],
            'Primary_Visa_Sub_Class__c'                 =>      $attributes['visa'],
            'Primary_Purchase_Asset_Type__c'            =>      $purchase_list[0]['Asset_Type__c'],
            'Primary_Purchase_Asset_Sub_Type__c'        =>      $purchase_list[0]['Asset_Sub_Type__c'],

        ];

    }

    public function getSecondaryLeadMapping($id, $attributes, $relationships, $occupancies, $addresses)
    {
        $related_occupancies = $relationships['occupancies']['data'];

        // dd($occupancies);

        if (!empty($related_occupancies)) {

            foreach ($occupancies as $key => $value) {

                $occ = $value['attributes'];

                if ($occ['occupancy-situation'] == 'Current') {
                    $person = $value['relationships']['person']['data']['id'];

                    if ($person == $id) {

                        // list($current_address) = Helpers::getCurrentOccupancy($value, $addresses);
                        $occ_key = $key;
                    }
                }
            }

            // dd($occupancies[$occ_key]);

            // $occu = $occupancies[$occ_key];

            // list($current_address) = Helpers::getCurrentOccupancy($occupancies, $addresses, $key);
        }
        
        return [

            'Secondary_Email__c'                        =>      $attributes['email'],
            'Secondary_First_Name__c'                   =>      $attributes['first-name'],
            'Secondary_Last_Name__c'                    =>      $attributes['last-name'],
            'Secondary_Middle_Name__c'                  =>      $attributes['middle-name'],
            'Secondary_Mobile__c'                       =>      $attributes['mobile-phone'],
            'Secondary_Age_of_Dependants__c'            =>      $attributes['age-of-dependants'],
            'Secondary_Bankruptcy_Status__c'            =>      $attributes['bankruptcy-status'],
            'Secondary_Birthdate__c'                    =>      $attributes['date-of-birth'],
            'Secondary_Credit_Status__c'                =>      $attributes['credit-status'],
            'Secondary_Declared_Date__c'                =>      $attributes['bankruptcy-declared-date'],
            'Secondary_Discharge_Date__c'               =>      $attributes['bankruptcy-discharge-date'],
            'Secondary_Location__c'                     =>      "",
            'Secondary_Gender__c'                       =>      $attributes['gender'],
            'Secondary_Marital_Status__c'               =>      $attributes['marital-status'],
            'Secondary_Number_of_Dependants__c'         =>      $attributes['number-of-dependants'],
            'Secondary_Previous_Bankrupt__c'            =>      $attributes['previous-bankrupt'],
            'Secondary_Primary_Country_of_Citizen__c'   =>      $attributes['primary-country-of-citizenship'],
            'Secondary_Secondary_Country_of_Citiz__c'   =>      $attributes['secondary-country-of-citizenship'],
            'Secondary_Visa_Expiry_Date__c'             =>      $attributes['visa-expiry-date'],
            'Secondary_Visa_Sub_Class__c'               =>      $attributes['visa'],

        ];


    }



}


?>