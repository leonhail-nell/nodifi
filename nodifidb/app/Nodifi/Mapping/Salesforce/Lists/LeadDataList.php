<?php

namespace App\Nodifi\Mapping\Salesforce\Lists;

use App\Http\Controllers\SalesforceDataController;
use App\Http\Helpers\LeadRelatedDataHelpers as Helpers;
use App\Models\Application\Application;
use App\Nodifi\Enum\Values\Form;
use App\Nodifi\Mapping\Salesforce\ApplicationData;

class LeadDataList
{
    private $partition;
    private $channel;
    private $calculations;
    private $accounts;
    private $incomes;
    private $primary_role;
    private $loans;
    private $boxes;
    private $current_address;
    private $purchase_list;
    private $addresses;
    private $occupancies;
    private $primary_income;
    private $secondary_income;

    public function getList()
    {
        $business = [];
        $lead_data = [];

        $levin = ApplicationData::$levin;
        $resources = ApplicationData::$resources;
        $application = ApplicationData::$application;
        $this->app = Application::find($application['id']);
        $this->sub = $this->app->assistersubmissions->firstWhere('active', 1);

        $channel = Helpers::getChannel();
        $partition = Helpers::getPartition($channel);

        $this->addresses = ($resources['addresses']) ?? null;
        $this->occupancies = ($resources['occupancies']) ?? null;

        $primary_role = Helpers::getPrimaryRole($resources['calculations'], $resources['accounts']);

        if (isset($resources['people'])) {
            $primary_people = Helpers::getLeadPrimaryPerson($resources['calculations'], $resources['people']);
            $primary_people_id = $primary_people['id'];
        } else {
            $primary_people_id = null;
        }

        [$current_address, $current_occupancy] = Helpers::getCurrentOccupancy($this->occupancies, $this->addresses, $primary_people_id);

        $purchaseList = new PurchaseList();

        $this->partition = $partition;
        $this->channel = $channel;
        $this->calculations = $resources['calculations'];
        $this->boxes = ($resources['boxes']) ?? null;
        $this->current_address = $current_address;
        $this->purchase_list = $purchaseList->getList($resources);
        $this->loans = $resources['loans'];

        $lead_data = $this->getLoansLeadMapping($resources['loans']);

        foreach ($resources['accounts'] as $key => $value) {
            $attributes = $value['attributes'];

            if ($value['type'] == 'people') {
                if ($primary_people_id == $value['id']) {
                    $this->primary_income = Helpers::getRelatedIncomeByPersonId($resources['incomes'], $value['id']);
                    $primary_person = $this->getLeadPrimaryPersonMapping($attributes);

                    $lead_data += $primary_person;
                } else {
                    $this->secondary_income = Helpers::getRelatedIncomeByPersonId($resources['incomes'], $value['id']);
                    $secondary_person = $this->getSecondaryLeadMapping($value['id'], $attributes);

                    $lead_data += $secondary_person;
                }
            } elseif ($value['id'] == $primary_role['id']) {
                $business = $this->getLeadBusinessMapping($attributes);
            }
        }

        if (! empty($business)) {
            $lead_data = $lead_data += $business;
        }

        $id = $resources['calculations']['relationships']['application']['data']['id'];
        $application = Application::find($id);

        // * Set Introducer / Introducer Support -------------------------

        if (! empty($application)) {
            $introducer = Helpers::setIntroducerAndSupport($application, 'Lead');

            if (! empty($introducer)) {
                $lead_data = array_merge($lead_data, $introducer);
            }
        }

        return $lead_data;
    }

    public function getLeadBusinessMapping($attributes)
    {
        $salesforce = new SalesforceDataController();

        return [
                // 'ABN__c'                             =>      $attributes['abn-number'],
                'ACN__c'                                =>      $attributes['acn-number'],
                'Business_Legal_Name__c'                =>      $attributes['business-legal-name'],
                'Business_Name__c'                      =>      $attributes['registered-business-name'],
                'Cash_Flow_Forecast_Available__c'       =>      $attributes['cash-flow-forecast-available'],
                'Date_Registered_ABN__c'                =>      $attributes['date-registered-abn'],
                'Date_Registered_GST__c'                =>      $attributes['date-registered-gst'],
                'Deposit_Available__c'                  =>      $attributes['deposit-available'],
                'GST_Registered__c'                     =>      ($attributes['gst-registered'] == 'Yes') ? true : false,
                'Last_Income_Tax_Return_Available__c'   =>      $attributes['last-tax-return-available'],
                'Nature_of_Business__c'                 =>      $attributes['nature-of-business'],

        ];
    }

    public function getLeadPrimaryPersonMapping($attributes)
    {
        $salesforce = new SalesforceDataController();
        date_default_timezone_set('Australia/Adelaide');
        // $visa_expiry_date =  (!empty($attributes['visa-expiry-date'])) ? date('Y-m-d\TH:i:sP', strtotime($attributes['visa-expiry-date'])) : null;
        $visa_expiry_date = (! empty($attributes['visa-expiry-date'])) ? date('Y-m-d', strtotime($attributes['visa-expiry-date'])) : null;
        $number_of_dependants = (! empty($attributes['number-of-dependants'])) ? $attributes['number-of-dependants'] : 0;

        return [

            'Email'                                     =>      $attributes['email'],
            'FirstName'                                 =>      $attributes['first-name'],
            'LastName'                                  =>      $attributes['last-name'],
            'MiddleName'                                =>      $attributes['middle-name'],
            'MobilePhone'                               =>      $attributes['mobile-phone'],
            // 'Box_Folder_ID__c'                          =>      $this->boxes[0]['attributes']['folder'] ?? null,
            'NOD_Box_Folder_ID_Partner_Facing__c'       =>      $this->boxes[0]['attributes']['folder'] ?? null,
            'NOD_Box_Folder_ID_Customer_Facing__c'      =>      $this->boxes[0]['attributes']['b2c-folder'] ?? null,
            'Primary_Age_of_Dependants__c'              =>      $attributes['age-of-dependants'],
            'Primary_Bankruptcy_Status__c'              =>      $attributes['bankruptcy-status'],
            'Primary_Birthdate__c'                      =>      $attributes['date-of-birth'],
            'Primary_Credit_Status__c'                  =>      $attributes['credit-status'],
            'Primary_Declared_Date__c'                  =>      $attributes['bankruptcy-declared-date'],
            'Primary_Discharge_Date__c'                 =>      $attributes['bankruptcy-discharge-date'],
            'Primary_Location__c'                       =>      $this->setLocation($this->current_address, null),
            'Primary_Gender__c'                         =>      $attributes['gender'],
            'Primary_Marital_Status__c'                 =>      $attributes['marital-status'],
            'Primary_Number_of_Dependants__c'           =>      $number_of_dependants,
            'Primary_Previous_Bankrupt__c'              =>      $attributes['previous-bankrupt'],
            'Primary_Primary_Country_of_Citizenship__c' =>      $attributes['primary-country-of-citizenship'],
            'Primary_Secondary_Country_of_Citizen__c'   =>      $attributes['secondary-country-of-citizenship'],
            'Primary_Visa_Expiry_Date__c'               =>      $visa_expiry_date,
            'Primary_Visa_Sub_Class__c'                 =>      Helpers::getVisa($attributes['visa']),
            'Primary_Purchase_Asset_Type__c'            =>      $this->purchase_list[0]['Asset_Type__c'] ?? null,
            'Primary_Purchase_Asset_Sub_Type__c'        =>      $this->purchase_list[0]['Asset_Sub_Type__c'] ?? null,
            'Primary_Employment_Start_Date__c'          =>      $this->primary_income['attributes']['start-date'] ?? null,
            'Primary_Employment_Situation__c'           =>      $this->primary_income['attributes']['income-situation'] ?? null,
            'Referral_Type__c'                          =>      $this->app->salesforce_referral_type,

        ];
    }

    public function getSecondaryLeadMapping($id, $attributes)
    {
        $salesforce = new SalesforceDataController();
        date_default_timezone_set('Australia/Adelaide');
        // $visa_expiry_date =  (!empty($attributes['visa-expiry-date'])) ? date('Y-m-d\TH:i:sP', strtotime($attributes['visa-expiry-date'])) : null;
        $visa_expiry_date = (! empty($attributes['visa-expiry-date'])) ? date('Y-m-d', strtotime($attributes['visa-expiry-date'])) : null;
        $number_of_dependants = (! empty($attributes['number-of-dependants'])) ? $attributes['number-of-dependants'] : 0;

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
            'Secondary_Location__c'                     =>      $this->setLocation(null, $id, $this->occupancies, $this->addresses),
            'Secondary_Gender__c'                       =>      $attributes['gender'],
            'Secondary_Marital_Status__c'               =>      $attributes['marital-status'],
            'Secondary_Number_of_Dependants__c'         =>      $number_of_dependants,
            'Secondary_Previous_Bankrupt__c'            =>      $attributes['previous-bankrupt'],
            'Secondary_Primary_Country_of_Citizen__c'   =>      $attributes['primary-country-of-citizenship'],
            'Secondary_Secondary_Country_of_Citiz__c'   =>      $attributes['secondary-country-of-citizenship'],
            'Secondary_Visa_Expiry_Date__c'             =>      $visa_expiry_date,
            'Secondary_Visa_Sub_Class__c'               =>      Helpers::getVisa($attributes['visa']),
            'Secondary_Employment_Start_Date__c'        =>      ($this->secondary_income != null) ? $this->secondary_income['attributes']['start-date'] : null,
            'Secondary_Employment_Situation__c'         =>      ($this->secondary_income != null) ? $this->secondary_income['attributes']['income-situation'] : null,

        ];
    }

    public function getLoansLeadMapping()
    {
        $attributes = $this->loans['attributes'];
        $asset_type = isset($this->purchase_list[0]['Asset_Type__c']) ? $this->purchase_list[0]['Asset_Type__c'] : null;
        $sub_asset_type = isset($this->purchase_list[0]['Asset_Sub_Type__c']) ? $this->purchase_list[0]['Asset_Sub_Type__c'] : null;
        $required_loan_amunt = isset($this->purchase_list[0]['Required_Loan_Amount__c']) ? $this->purchase_list[0]['Required_Loan_Amount__c'] : null;
        $purchase_price = isset($this->purchase_list[0]['Purchase_Price__c']) ? $this->purchase_list[0]['Purchase_Price__c'] : null;
        $loan_type = $this->getLeadLoanType($attributes);

        // $isTickNFlick = $this->app->leads()->where('form', "Tick n Flick")->exists();
        // $nod_submission_type = ($isTickNFlick) ? "Lead" : "Full Application";
        $otherLeadSource = $this->getLeadSource();
        // $isPMC = $this->app->leads()->form(Form::priceMyCar())->exists();
        $nod_submission_type = Helpers::setSubmissionType($this->app);

        $commitments = $this->app->commitments()->get();
        $terms = $this->formatTermsAndCommitments($commitments);

        return  [

            'Finance_For_Business_Purposes__c'  =>      $attributes['finance-for-business-purposes'],
            'Loan_Type__c'                      =>      $loan_type,
            'Bypass_Dupecheck__c'               =>      true,
            'Lead_Application_Type__c'          =>      Helpers::getApplicationType($this->calculations),
            'Lead_Loan_Amount__c'               =>      $attributes['requested-required-loan-amount'] ?? 0,
            'Loan_Purpose__c'                   =>      Helpers::getLeadPurpose($asset_type, $sub_asset_type, $loan_type),
            'Primary_Purchase_Sale_Type__c'     =>      $attributes['sale-type'],
            'Purchase_Price__c'                 =>      $purchase_price,
            'Requested_Payment_Frequency__c'    =>      $attributes['requested-payment-frequency'],
            'Channel__c'                        =>      $this->channel,
            'Partition__c'                      =>      $this->partition,
            'NODIFI_Submission_Type__c'         =>      ($this->partition == 'Nodifi' && is_null($otherLeadSource)) ? $nod_submission_type : null,
            'Is_FullApp__c'                     =>      ($nod_submission_type == 'Full Application'),
            'Is_Hybrid_TnF__c'                  =>      boolval($this->app->hybrid_tnf),
            'RecordTypeId'                      =>      Helpers::getLeadRecordType($attributes['loan-type']),
            'Closed_Reason__c'                  =>      null,
            'From_Positive_Path__c'             =>      false,
            'Latest_Comment__c'                 =>      null,
            'Lead_Creation_Method__c'           =>      'Frontend Load',
            'Positive_Path_Latest_Screen__c'    =>      'LPA - Roles',
            'Selected_Path__c'                  =>      'Lead Preliminary Assessment',
            'Stage__c'                          =>      'Open',
            'Status'                            =>      'New',
            'Inbound_Submission_Comments__c'    =>      $attributes['submission-comments'],
            'Client_Ideal_Repayment__c'         =>      number_format((float) $attributes['quoted-monthly-payments'], 2, '.', ''),
            'Term_Requested__c'                 =>      $attributes['quoted-term-months'] ? $attributes['quoted-term-months'].' months' : null,
            'Payment_Terms__c'                  =>      $attributes['quoted-payment-terms'],
            'Balloon_Requested__c'              =>      $attributes['quoted-balloon'],
            'Mentioned_Rate__c'                 =>      $attributes['quoted-customer-rate'],
            'Scenario__c'                       =>      data_get($this->sub->external_data, 'sf-case'),
            'LeadSource'                        =>      $otherLeadSource,
            'Accepted_Nodifi_Terms__c'          =>      $terms,

        ];
    }

    private function setLocation($current_address, $person_id, $occupancies = null, $addresses = null)
    {
        if (! empty($current_address)) {
            if ($occupancies != null) {
                [$current_address] = Helpers::getCurrentOccupancy($occupancies, $addresses, $person_id);
            }

            return Helpers::getLocation($current_address);
        }
    }

    private function getLeadLoanType($loan)
    {
        if ($loan['loan-type'] == 'Unsecured') {
            if ($loan['finance-for-business-purposes'] == 'Yes') {
                $loan_type = 'Business Funding';
            } else {
                $loan_type = 'Unsecured Personal Loan';
            }
        } else {
            $loan_type = $loan['loan-type'];
        }

        return $loan_type;
    }

    private function formatTermsAndCommitments($commitments)
    {
        $terms = '';

        foreach ($commitments as $commitment) {
            $dateTerm = date('Y-m-d', strtotime($commitment->created_at));
            $terms .= '<b>Date: </b>'.$dateTerm.'<br>';
            $terms .= '<b>Terms and Conditions: </b>';
            $commTerms = $commitment->terms()->pluck('content')->toArray();
            $terms .= '<ul>';
            foreach ($commTerms as $content) {
                $terms .= '<li>'.$content.'</li><br>';
            }
            $terms .= '</ul>';
            $terms .= '<br><br>';
        }

        return $terms;
    }

    private function getLeadSource()
    {
        if ($this->app->leads()->form(Form::priceMyCar())->exists()) {
            return FORM::priceMyCar()->value;
        }
        if ($this->app->leads()->form(Form::leadify())->exists()) {
            return FORM::leadify()->value;
        }
        if ($this->app->leads()->form(Form::carBuyers())->exists()) {
            return FORM::carBuyers()->value;
        }

    }
}
