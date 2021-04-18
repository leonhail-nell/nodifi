<?php

namespace App\Traits\Leads;

use App\Http\Controllers\SalesforceDataController;
use App\Http\Helpers\LeadRelatedDataHelpers as Helpers;

trait LeadData
{
    private $partition, $channel, $calculations;

    public function getLeadData($accounts, $incomes, $primary_role, $loans, $purchases, $calculations, $boxes, $current_address, $purchase_list, $addresses, $occupancies, $partition, $channel)
    {
        $business = array();
        $lead_data = array();
        $person_count = 1;

        $this->partition = $partition;
        $this->channel   = $channel;
        $this->calculations = $calculations;


        $lead_data = $this->getLoansLeadMapping($loans);

        foreach ($accounts as $key => $value) {

            $attributes = $value['attributes'];

            if ($value['type'] == 'people') {

                //get the first created person as primary person if primary applicant is business

                $primary_income = Helpers::getRelatedIncomeByPersonId($incomes, $value['id']);
                $primary_person = $this->getLeadPrimaryPersonMapping($attributes, $boxes, $current_address, $purchase_list, $primary_income);

                $lead_data += $primary_person;
                
               if ($person_count == 1) { // DONT FORGET : change this to greater than 1

                    $secondary_income = Helpers::getRelatedIncomeByPersonId($incomes, $value['id']);
                    $secondary_person = $this->getSecondaryLeadMapping($value['id'], $attributes, $occupancies, $addresses, $secondary_income);

                    $lead_data += $secondary_person;
                    
                }

                $person_count++;

            }elseif($value['id'] == $primary_role['id']){

                $business = $this->getLeadBusinessMapping($attributes);

            }

        }

        if (!empty($business)) {
            $lead_data = $lead_data += $business;
        }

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

    /* 
    * Planning to reuse this method in creation of lead so I dont use private variables
    */

    public function getLeadPrimaryPersonMapping($attributes, $boxes, $current_address, $purchase_list, $primary_income)
    {
        $salesforce = new SalesforceDataController();
        date_default_timezone_set('Australia/Adelaide');
        $visa_expiry_date =  date('Y-m-d\TH:i:sP', strtotime($attributes['visa-expiry-date']));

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
            'Primary_Location__c'                       =>      $this->setLocation($current_address, null),
            'Primary_Gender__c'                         =>      $attributes['gender'],
            'Primary_Marital_Status__c'                 =>      $attributes['marital-status'],
            'Primary_Number_of_Dependants__c'           =>      $attributes['number-of-dependants'],
            'Primary_Previous_Bankrupt__c'              =>      $attributes['previous-bankrupt'],
            'Primary_Primary_Country_of_Citizenship__c' =>      $attributes['primary-country-of-citizenship'],
            'Primary_Secondary_Country_of_Citizen__c'   =>      $attributes['secondary-country-of-citizenship'],
            'Primary_Visa_Expiry_Date__c'               =>      $visa_expiry_date,
            'Primary_Visa_Sub_Class__c'                 =>      $salesforce->fetchVisaSubClass($attributes['visa']),
            'Primary_Purchase_Asset_Type__c'            =>      $purchase_list[0]['Asset_Type__c'],
            'Primary_Purchase_Asset_Sub_Type__c'        =>      $purchase_list[0]['Asset_Sub_Type__c'],
            "Primary_Employment_Start_Date__c"          =>      $primary_income['attributes']['start-date'],
            "Primary_Employment_Situation__c"           =>      $primary_income['attributes']['income-situation'],

        ];

    }

    public function getSecondaryLeadMapping($id, $attributes, $occupancies, $addresses, $secondary_income)
    {
        $salesforce = new SalesforceDataController();
        date_default_timezone_set('Australia/Adelaide');
        $visa_expiry_date =  date('Y-m-d\TH:i:sP', strtotime($attributes['visa-expiry-date']));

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
            'Secondary_Location__c'                     =>      $this->setLocation(null, $id, $occupancies, $addresses),
            'Secondary_Gender__c'                       =>      $attributes['gender'],
            'Secondary_Marital_Status__c'               =>      $attributes['marital-status'],
            'Secondary_Number_of_Dependants__c'         =>      $attributes['number-of-dependants'],
            'Secondary_Previous_Bankrupt__c'            =>      $attributes['previous-bankrupt'],
            'Secondary_Primary_Country_of_Citizen__c'   =>      $attributes['primary-country-of-citizenship'],
            'Secondary_Secondary_Country_of_Citiz__c'   =>      $attributes['secondary-country-of-citizenship'],
            'Secondary_Visa_Expiry_Date__c'             =>      $visa_expiry_date,
            'Secondary_Visa_Sub_Class__c'               =>      $salesforce->fetchVisaSubClass($attributes['visa']),
            "Secondary_Employment_Start_Date__c"        =>      $secondary_income['attributes']['start-date'],
            "Secondary_Employment_Situation__c"         =>      $secondary_income['attributes']['income-situation'],

        ];
    }

    public function getLoansLeadMapping($loans)
    {
        $related_kind = $loans['relationships']['kind']['data']['id'];
        $attributes = $loans['attributes'];

        return  [

            "Finance_For_Business_Purposes__c"  =>      $attributes['finance-for-business-purposes'],
            "Loan_Type__c"                      =>      $this->getLeadLoanType($loans),
            "Bypass_Dupecheck__c"               =>      true,
            "Lead_Application_Type__c"          =>      $this->calculations['attributes']['application-type'],
            "Lead_Loan_Amount__c"               =>      $attributes['lead-loan-amount'],
            "Loan_Purpose__c"                   =>      $attributes['lead-purpose'],
            "Loan_Type__c"                      =>      $attributes['loan-type'],
            "Primary_Purchase_Sale_Type__c"     =>      $attributes['sale-type'],
            "Purchase_Price__c"                 =>      $attributes['sum-purchase-price'],
            "Requested_Payment_Frequency__c"    =>      $attributes['requested-payment-frequency'],
            "Channel__c"                        =>      $this->channel,
            "Partition__c"                      =>      $this->partition,
            "RecordTypeId"                      =>      Helpers::getLeadRecordType($attributes['loan-type']),
            "Closed_Reason__c"                  =>      null,
            "From_Positive_Path__c"             =>      false,
            "Latest_Comment__c"                 =>      null,
            "Lead_Creation_Method__c"           =>      "Frontend Load",
            "Positive_Path_Latest_Screen__c"    =>      "LPA - Roles",
            "Selected_Path__c"                  =>      "Lead Preliminary Assessment",
            "Stage__c"                          =>      "Open",
            "Status"                            =>      "New",

        ];


    }

    private function setLocation($current_address, $person_id, $occupancies = null, $addresses = null)
    {
        if (empty($current_address)) {
            list($current_address) = Helpers::getCurrentOccupancy($occupancies, $addresses, $person_id);
        }
   
        $loc = "";
        $salesforce = new SalesforceDataController();
        $address = $salesforce->fetchLocation($current_address);
        if ($address) {
            $loc = $address[0]->Id;
        }

        return $loc;
    }

    private function getLeadLoanType($loans)
    {
        $loan = $loans['attributes'];

        if ($loan['loan-type'] == "Unsecured") {
            if ($loan['finance-for-business-purposes'] == "Yes") {
                return "Business Funding";
            } else {
                return "Unsecured Personal Loan";
            }

            return $loan['loan-type'];
        }
    } 

  


}


?>