<?php

namespace App\Traits;

use App\Http\Controllers\SalesforceDataController;
use App\Models\Application\Application;
use App\User;

use Carbon\Carbon;

use DateTime;

trait BidPDF
{
    protected $loans;
    protected $ownership;
    
    protected $guid;

    public function __construct(Application $application)
    {
        $this->application      = $application;
        $this->loan             = $application->loan()->first();
        // $this->quotes           = $this->loans->quote()->first();
        // $this->accounts         = $this->loans->account()->first();
        // $this->address_acc      = $this->accounts->addresses()->first();
        // $this->case             = $this->accounts->cases()->first();
        // $this->assets           = $this->accounts->assets()->get();
        // $this->liabilities      = $this->accounts->liabilities()->get();
        
        $this->contacts         = $this->accounts->contacts()->get();
        
        $this->ownership = ($this->contacts->count()>1) ? "Joint" : $this->accounts->primary_contact()->firstname;

    }

    private function  getAddress($addresses)
    {
        return $addresses->street_number . ' ' .
            $addresses->street_name . ' ' .
            $addresses->street_type . ' ' .
            $addresses->suburb . ' ' .
            $addresses->state . ' ' .
            $addresses->country;
    }

    public function getApplicants()
    {
        foreach ($this->contacts as $key => $contact) {

            $addresses = $contact->primary_address();
            $address = $this->getAddress($addresses);

            $borrower[] =  ['firstname' => $contact['firstname'], 
                            'lastname' => $contact['lastname'],
                            'address' => $address
                            ];
        }

        return $borrower;

    }
    
    private function getIncomesData($income)
    {
        $data = array();
        switch($income->sf_record_type){
            case "Centrelink":
                $data['type']        = $income->sf_income_type;
                $data['situation']   = $income->employment_situation;
                $data['amount']      = $income->centrelink_income;
            break;
            case "Child Support":
                $data['type']        = $income->sf_record_type;
                $data['situation']   = $income->employment_situation;             
                $data['amount']      = $income->family_support_income;
            break;
            case "Investment Income":
                $data['type']        = $income->sf_income_type;
                $data['situation']   = $income->employment_situation;
                $data['amount']      = $income->investment_income;
            break;
            case "Other Income":
                $data['type']        = $income->sf_income_type;
                $data['situation']   = $income->employment_situation;
                $data['amount']      = $income->work_cover_monthly_net_amount;
            break;
            case "PAYG Employment":
                $data['type']        = $income->sf_record_type;
                $data['situation']   = $income->employment_situation;
                $data['amount']      = $income->employer_net_monthly_standard_income;
            break;
            case "Self-Employed":
                $data['type']        = $income->sf_record_type;
                $data['situation']   = $income->employment_situation;
                $data['amount']      = $income->selfemp_income_before_tax_annual;
            break;
            default:
                $data['type']        = $income->sf_record_type;
                $data['situation']   = $income->no_income_reason;
                $data['amount']      = 0;
            break;
        }
        
        return $data;
    }
    
    public function getIncomes()
    {
        $total_income = 0;
        foreach ($this->contacts as $key => $contact) {
            $applicantName = $contact->firstname;
            $return_data[$applicantName] = array();
            $incomes = $contact->incomes()
                               ->where('employment_situation','!=','Previous')
                               ->get();
            foreach ($incomes as $income) {
                
                $data = $this->getIncomesData($income);
                
                $amount = ($data['type'] == "Self-Employed") ? ($data['amount']/12) : $data['amount'];
               
                $inc = [
                    "Type"              => $data['type'],
                    "Income Situation"  => $data['situation'],
                    "Ownership"         => $applicantName,
                    "Frequency"         => "Monthly",
                    "Amount"            => "$ ".number_format($amount,2)
                ];
                $total_income += $amount;
                array_push($return_data[$applicantName],$inc);
            }
        }
        
        $return_data['Monthly Total'] = "$ ".number_format($total_income,2);
        
        return $return_data;
    }
     
    public function getExpenses()
    {
        $return_data = array();
        $total_expense = 0;
        $expenses['Food & Clothing']       = $this->case->living_food_clothing;
        $expenses['Transport']             = $this->case->living_transport;
        $expenses['Utilities & Rates']     = $this->case->living_utilities_rates;
        $expenses['Lifestyle']             = $this->case->living_lifestyle;
        $expenses['TV & Communications']   = $this->case->living_tv_communication;
        $expenses['Child Care Fees']       = $this->case->living_child_care_fees;
        $expenses['Family Maintenance']    = $this->case->living_family_maintenance;
        $expenses['Insurance']             = $this->case->living_insurance;
        $expenses['Education']             = $this->case->living_education;
        $expenses['Other Living Expense']  = $this->case->living_other_living_expense;
        
        foreach ($expenses as $key => $expense) {
            $exp = [
                "Type"      => $key,
                "Ownership" => $this->ownership,
                "Frequency" => "Monthly",
                "Amount"    => "$ ".number_format($expense,2)
            ];
            $total_expense += $expense;
            array_push($return_data,$exp);
        }
        
        $return_data['Monthly Total'] = "$ ".number_format($total_expense,2);
        
        return $return_data;
        
    }
    
    public function getAssets()
    {
        $total_asset = 0;
        foreach ($this->contacts as $key => $contact) {
            $applicantName = $contact->firstname;
            $return_data[$applicantName] = array();
            $assets = $contact->assets()->get();
            foreach ($assets as $asset) {
                
                if(in_array($asset->sf_record_type,['Cash in Bank','Other Investment','Stock & Equipment','Vehicle - Other'])){
                    $type = $asset->sf_asset_type;
                } else {
                    $type = $asset->sf_record_type;
                }
               
                $ass = [
                    "Type"        => $type,
                    "Details"     => $asset->description,
                    "Ownership"   => $applicantName,
                    "Value"       => "$ ".number_format($asset->value,2)
                ];
                $total_asset += $asset->value;
                array_push($return_data[$applicantName],$ass);
            }
        }
        
        $return_data['Total'] = "$ ".number_format($total_asset,2);
        
        return $return_data;
    }
    
    public function getLiabilities()
    {
        $total_liability = 0;
        foreach ($this->contacts as $key => $contact) {
            $applicantName = $contact->firstname;
            $return_data[$applicantName] = array();
            $liabilities = $contact->liabilities()->get();
            
            foreach ($liabilities as $liability) {
                $data = $this->getLiabilityData($liability->toArray());
                $total_liability += $data['monthly_payment'];
                unset($data['monthly_payment']);
                array_push($return_data[$applicantName],$data);
            }
            
        }
        
        $return_data['Monthly Total'] = "$ ".number_format($total_liability,2);
        
        return $return_data;
    }
    
    public function getLiabilityData($liability)
    {
        $data = array();
        $excluded_field = ['id','created_at','updated_at','deleted_at','loanapp_account_id','loanapp_contact_id','sf_object_id','case','record_type','type','sf_record_type','start_date','end_date'];
        
        $currency_field = ['amount_financed','amount_owing','credit_limit','monthly_payment'];
        $rate_field = ['interest_rate','percentage_owned'];
        
        foreach ($liability as $field => $value) {
            
            if( !in_array($field,$excluded_field) ){
                $field = ($field == 'sf_liability_type') ? 'type' : $field;
                $field = ($field == 'financial_institution') ? 'lender' : $field;
                
                if( in_array($field, array_merge($currency_field,$rate_field) ) && is_null($value) ){
                    $value = 0;
                }
                
                if($field == 'monthly_payment')
                    $data[$field] = $value;
                    
                $label = $this->sanitizeKeys($field);
                
                if(in_array($field,$currency_field)){
                    $data[$label] = "$ ".number_format($value,2);
                } else if(in_array($field,$rate_field)) {
                    $data[$label] = $value."%";
                } else {
                    $data[$label] = $value;
                }
                
                
            }
        }
        
        return $data;
        
    }

    public function getBorrowerSummary()
    {  

        foreach ($this->contacts as $key => $contact) {

            $addresses = $contact->addresses()->orderBy('date_start','desc')->get();
            $incomes = $contact->incomes()->get();
            $name = $contact['firstname'] . ' ' . $contact['lastname'];

            $borrower[$name]['personal_details'] = [
                'name' => $name,
                'dob' => $this->getDateFormat($contact->birthdate),
                'gender' => $contact->gender,
                'marital_status' => $contact->marital_status,
            ];

            $borrower[$name]['identification'] = [
                'drivers_licence_number' => $contact->drivers_licence_number,
                'bank_account' => $this->case->bank_account_number,
            ];

            $borrower[$name]['contact'] = [
                'home' => $contact->home_phone,
                'business' => '',
                'mobile' => $contact->mobile,
                'email' => $contact->email,
            ];

            $borrower[$name]['citizenship'] = [
                'citizenship' => $contact->primary_country_of_citizenship,
                'visa' => $contact->visa_subclass,
            ];

            $borrower[$name]['dependants'] = [
                'dependants' => $contact->age_of_dependants,
            ];

            foreach ($addresses as $key => $value) {

                if ($value->is_primary_address == 1) {
                    $residential_status = "Current";
                    $date = $this->getDateFormat($value->date_start);
                } else {
                    $residential_status = "Previous";
                    $date = $this->getDateFormat($value->date_start) . ' - ' . $this->getDateFormat($value->date_end);
                }

                $borrower[$name]['address_history'][] = ['address' => $this->getAddress($value), 'date' => $date, 'status' => $residential_status];
            }

            //employment history
            $incomes = $contact->incomes()->get();

            foreach ($incomes as $key => $income) {

                $address = $income->addresses()->first();

                $borrower[$name]['employment_history'][] = 
                [
                'record_type' => $income->record_type, 
                'job_title' => $income->employer_job_title, 
                'employer_name' => $income->employer_name, 
                'start_date' => $this->getDateFormat($income->employer_date_commenced), 
                'end_date' => $this->getDateFormat($income->employer_date_completed), 
                'employment_situation' => $income->employment_situation,
                'employer_job_status' => $income->employer_job_status,
                'address' => [
                        $this->getAddress($address)
                    ]
                ];

            }
            
        }

        // dd($borrower);

        return  $borrower;

    }
    
    private function sanitizeKeys($data)
    {
        $data = str_replace("_"," ",$data);
        $data = ucwords($data);
        
        return $data;
    }
    
    private function getBrokerId()
    {
        $loanapp = $this->loans;
        $loanappCase = $this->case;
        $salesforce = new SalesforceDataController();

        $brokerId = $loanappCase->connective_broker_lookup;
        /*if ($loanappCase->connective_broker_lookup == '') {
            $brokerId = $loanappCase->introducer_support_lookup; 
        }*/
        if (empty($brokerId)) {
            // get the broker details of user_id of loanapp
            $user = $loanapp->user;
            
            if ($user->is_referral_contact == 1) {

                if($loanapp->supported_broker_mercury_id != null || !empty($loanapp->supported_broker_mercury_id))
                {
                    $supported_broker = User::find($loanapp->supported_broker_mercury_id);
                    $brokerId = $supported_broker->sf_relationship_id;

                }else{

                    $brokerId = $user->sf_relationship_id;
                }
                
            } else {
                $mercury_id = $user->mercury_id;
                //query to SF to get the partner id
                $boltBroker = $salesforce::fetchBrokerContactById($mercury_id);
                $brokerId = $boltBroker[0]->Id;
            }
        }

        return $brokerId;
    }


    public function getBrokerDetails()
    {
        $salesforce = new SalesforceDataController();
        $brokerId = $this->getBrokerId();

        $brokerData = $salesforce->fetchReferralCompanyContactById($brokerId);

        if (!empty($brokerData)) {

            $accoutName = $brokerData[0]->Contact_First_Name__c . ' ' . $brokerData[0]->Contact_Last_Name__c;

            $partner = "";
            $credit_auth_details = null;
            $licensee = null;

            if (isset($brokerData[0]->Partner__c)) {
                //get Partner Name
                $partnerSF = $salesforce->fetchPartnerById($brokerData[0]->Partner__c);

                //get the Legal Entity Name
                if ($partnerSF) {
                   $legal_entity_name =  $salesforce->fetchLegalEntityName($partnerSF[0]->Legal_Entity_Name__c);
                }

                $partner = $partnerSF[0];
            }

            if ($partner) {
                
                if(isset($brokerData[0]->Credit_Rep_or_Employee__c) && $brokerData[0]->Credit_Rep_or_Employee__c  == "Employee"){
                    $credit_auth_details = (isset($partner->Credit_Authority_Number__c)) ? "Australian Credit License Number: ".$partner->Credit_Authority_Number__c : "Australian Credit License Number: N/A";
                } else {
                    $credit_auth_details = (isset($brokerData[0]->ACR_Number__c)) ? "Credit Representative Number: ".$brokerData[0]->ACR_Number__c : "Credit Representative Number: N/A";
                }
                
                if(isset($partner->Licensee__c)){
                    
                    $licensee = [
                        "name" => isset($partner->Licensee_Name__c) ? $partner->Licensee_Name__c : null,
                        "full_address" => isset($partner->Licensee_Full_Address__c) ? $partner->Licensee_Full_Address__c : null,
                        "abn" => isset($partner->Licensee_ABN__c) ? $partner->Licensee_ABN__c : null,
                        "email" => isset($partner->Licensee_Email__c) ? $partner->Licensee_Email__c : null
                    ];
                    
                    if(isset($partner->Licensee_ACL__c))
                        $licensee["number"] = "Australian Credit License Number: ".$partner->Licensee_ACL__c;
                    
                }
                
                // dd($partner);

                return [
                    "account" => [
                        'name' => $accoutName,
                        'partner_name' => isset($partner->Name) ? $partner->Name : null,
                        'full_address' => isset($partner->Full_Address__c) ? $partner->Full_Address__c : null,
                        'credit_auth_details' => $credit_auth_details,
                        'abn' => isset($partner->Partner_ABN1__c) ? $partner->Partner_ABN1__c : null,
                    ],
                    "licensee" => $licensee,
                    "legal_entity_name" => isset($legal_entity_name) ? $legal_entity_name[0]->Name : null,
                    "branding_color" => isset($partner->BrandingColour_Primary__c) ? $partner->BrandingColour_Primary__c : null,
                    "logo_url" => isset($partner->LogoURL__c) ? $partner->LogoURL__c : null
                ];
            }
        }

    }
    
    public function getYourBroker()
    {
        $return_data = array();
        $clients = array();
        
        foreach ($this->contacts as $key => $contact) {
            array_push($clients,$contact->firstname. " " . $contact->lastname);
        }
        
        $return_data['Client Name'] = implode(" and ", $clients);
        
        $salesforce = new SalesforceDataController();
        $brokerId = $this->getBrokerId();

        $brokerData = $salesforce->fetchReferralCompanyContactById($brokerId);
        $associatedAccount = $salesforce->fetchAccountById($brokerData[0]->Associated_Account__c);
        
        $return_data['Broker Name'] = (isset($associatedAccount[0]->Name)) ? $associatedAccount[0]->Name : "" ;
        $return_data['Broker Mobile'] = (isset($brokerData[0]->Contact_Mobile1__c)) ? $brokerData[0]->Contact_Mobile1__c : "";
        
        return $return_data;
    }
    
    public function getYourGoals()
    {
        $return_data = array();
        $loan_product = $this->case->loan_product;
        
        if($loan_product == "Personal Loan"){
            $return_data['What are you looking to do?'] = "Obtain an unsecured personal loan";
            $return_data['Immediate Golas and Objectives'] = "Borrow $ ".number_format($this->case->required_loan_amount,2)." for ".$this->case->personal_loan_reason.", without any security being provided.";
        } else {
            if($loan_product == "Consumer Asset"){
                $return_data['What are you looking to do?'] = "Obtain a secured loan for personal use";
                $return_data['Immediate Golas and Objectives'] = "Borrow $ ".number_format($this->case->required_loan_amount,2)." to purchase a ".$this->quotes->vehicle_year." ".$this->quotes->vehicle_make." ".$this->quotes->vehicle_model;
            }
        }
        
        
        
        return $return_data;
    }
    
    public function getSelectedProduct($lender_type=null)
    {
        $return_data = array();

        $bidLender = $this->bid->bidLender()
                            ->where('lender_type',$lender_type)
                            ->first();
        
        $return_data['Lender Name']            = $bidLender->lender_name;
        $return_data['Lender Class']           = $bidLender->lender_logo_class;
        $return_data['Loan Term']              = $bidLender->loan_term ." Months";
        $return_data['Balloon Amount']         = "$ ".number_format( $bidLender->balloon_amount ,2);
        $return_data['Rate Range From']        = number_format( $bidLender->rate_range_from ,2);
        $return_data['Rate Range To']          = number_format( $bidLender->rate_range_to ,2);
        $return_data['Payment Range From']     = "$ ".number_format( $bidLender->payment_range_from ,2);
        $return_data['Payment Range To']       = "$ ".number_format( $bidLender->payment_range_to ,2);
        $return_data['Required Loan Amount']   = "$ ".number_format( $bidLender->required_loan_amount ,2);
        $return_data['Loan Fees Amount']       = "$ ".number_format( $bidLender->loan_fees_amount ,2);
        $return_data['Total Loan Amount']      = "$ ".number_format( $bidLender->total_loan_amount ,2);
        $return_data['Total Cost Range From']  = "$ ".number_format( $bidLender->total_cost_range_from ,2);
        $return_data['Total Cost Range To']    = "$ ".number_format( $bidLender->total_cost_range_to ,2);
        
        if($lender_type == "Alternative")
            $return_data['Alternative Summary'] = $this->bid->alternative_summary;
        
        return $return_data;
    }
    
    public function getRationaleRecommendation()
    {
        $return_data = array();
        
        $return_data['Costs'] = $this->bid->recommendation_cost;
        $return_data['Your Stated Priorities'] = $this->bid->recommendation_priorities;
        $return_data['Your Stated Needs and Objectives'] = $this->bid->recommendation_needs_objectives;
        $return_data['Your Personal Circumstances'] = $this->bid->recommendation_circumstances;
        $return_data['Other'] = $this->bid->recommendation_other;
        
        return $return_data;
    }
    
    public function getLoanPreferences()
    {
        $return_data = array();
        
        $return_data['Lender Preference'] = $this->bid->client_lender_preference;
        $return_data['Why this Lender?'] = $this->bid->why_this_lender;
        $return_data['Budgeted Payment Amount'] ="$ ". number_format($this->bid->client_budgeted_monthly_repayment,2);
        $return_data['Repayment Frequency'] = $this->case->requested_payment_frequency;
        $return_data['Preferred Loan Term'] = $this->case->quoted_term_months." months";
        $return_data['Balloon Amount'] = "$ ".number_format($this->case->quoted_balloon,2);
        $return_data['Additional Payments'] = $this->bid->client_additional_payments;
        $return_data['When do you need the money/vehicle'] = $this->bid->client_settlement;
        $return_data['Private sale/dealership sale'] = $this->case->sale_type;
        $return_data['Rate your priorities'] = json_decode($this->bid->customer_priorities_ratings,true);
        $return_data['Other priorities'] = $this->bid->other_priorities;
        $return_data['loan_product'] = $this->case->loan_product;
        
        return $return_data;
    }
    
    public function getFullTransparencyP1()
    {
        $return_data = array();
        
        if(!$this->case->quoted_primary_lender_not_shown && !empty($this->quotes)){
            
            $selected_lender = $this->quotes->selected_lender;
            $results = json_decode($this->quotes->results,true);
            $results['lenders'] = $results['lenders'][$selected_lender];
            
            $orignation_fee = $results['lenders']["actual_payment"]["Broker Fee"];
            
        } else {
            
            $bidLender = $this->bid->bidLender()
                            ->where('lender_type','Primary')
                            ->first();
                            
            $orignation_fee = $bidLender->origination_fee;
        }
        
        
        $return_data['Origination Fee'] = "$ ".number_format($orignation_fee,2);
        
        $brokerDetails = $this->getBrokerDetails();
        
        $return_data['Business Name'] = $brokerDetails['legal_entity_name'];
        $return_data['loan_product'] = $this->case->loan_product;
        
        return $return_data;
    }
    
    public function getFullTransparencyP2()
    {
        $return_data = array();
        
        if(!$this->case->quoted_primary_lender_not_shown && !empty($this->quotes->results)){
            
            $selected_lender = $this->quotes->selected_lender;
            $results = json_decode($this->quotes->results,true);
            $results['lenders'] = $results['lenders'][$selected_lender];
            
            $setup_risk_fees = $results['lenders']['variables']['setup_risk_fee'];
            $ppsr_fee = $results['lenders']['variables']['ppsr'];
            $total_bank_fees = $results['lenders']["actual_payment"]["Bank Fees"];
            $credit_available_after = preg_replace("/[^0-9\.]/", "", $results['required_amount']);
            $monthly_afk = $results['lenders']["variables"]["monthly_account_fee"];
            $origination_fee = $results['lenders']["actual_payment"]["Broker Fee"];
            $broker_from_comm_inc_gst = $results['lenders']["base_rate_payment"]["Commission Inc GST"];
            $broker_to_comm_inc_gst = $results['lenders']["max_rate_payment"]["Commission Inc GST"];
            
        } else {
            
            $bidLender = $this->bid->bidLender()
                            ->where('lender_type','Primary')
                            ->first();
            
            $setup_risk_fees = $bidLender->risk_fee;
            $ppsr_fee = $bidLender->ppsr_fee;
            $total_bank_fees = ($bidLender->risk_fee + $bidLender->ppsr_fee + $bidLender->establishment_fee);
            $credit_available_after = number_format($bidLender->required_loan_amount,2);
            $monthly_afk = $bidLender->monthly_account_fee;
            $origination_fee = $bidLender->origination_fee;
            $broker_from_comm_inc_gst = $bidLender->brokerage_commission_from;
            $broker_to_comm_inc_gst = $bidLender->brokerage_commission_to;
            
        }
        
        
        // dd($results);
        $return_data['Setup and Risk Fees']              = "$ ".number_format($setup_risk_fees,2);
        $return_data['PPSR Fee']                         = "$ ".number_format($ppsr_fee,2);
        $return_data['Total Bank Fees']                  = "$ ".number_format($total_bank_fees,2);
        $return_data['Credit available after all fees']  = "$ ".$credit_available_after;
        $return_data['Monthly AKF']                      = "$ ".number_format($monthly_afk,2);
        $return_data['Origination Fee']                  = "$ ".number_format($origination_fee,2);
        $return_data['Brokerage Commission From']        = "$ ".number_format($broker_from_comm_inc_gst,2);
        $return_data['Brokerage Commission To']          = "$ ".number_format($broker_to_comm_inc_gst,2);
        $return_data['Partner Name']                     = $this->bid->referral_partner_name;
        $return_data['Referral Fee Estimate']            = "$ ".number_format($this->bid->referral_fee_estimate,2);
        $return_data['loan_product']                     = $this->case->loan_product;
        
        
        return $return_data;
    }
    
    public function getHowWeCalculated()
    {
        $return_data = array();
        
        if(!$this->case->quoted_primary_lender_not_shown && !empty($this->quotes->results)){
            
            $selected_lender = $this->quotes->selected_lender;
            $results = json_decode($this->quotes->results,true);
            $results['lenders'] = $results['lenders'][$selected_lender];
            
            $required_loan_amount = preg_replace("/[^0-9\.]/", "", $results['required_amount']);
            $total_bank_fees = $results['lenders']["actual_payment"]["Bank Fees"];
            $origination_fee = $results['lenders']["actual_payment"]["Broker Fee"];
            $total_amount_fee = $results['lenders']["actual_payment"]["NAF"];
            
        } else {
            
            $bidLender = $this->bid->bidLender()
                            ->where('lender_type','Primary')
                            ->first();
            
            $required_loan_amount = number_format($bidLender->required_loan_amount,2);
            $total_bank_fees = ($bidLender->risk_fee + $bidLender->ppsr_fee + $bidLender->establishment_fee);
            $origination_fee = $bidLender->origination_fee;
            $total_amount_fee = ($bidLender->required_loan_amount + $total_bank_fees + $origination_fee);
            
        }
        
        $return_data['Purchase & Payout Amount']    = "$ ".number_format( ($this->case->vehicle_purchase_price + $this->case->payout_amount) ,2);
        $return_data['Deposit & Trade in Amount']   = "$ ".number_format( ($this->case->cash_deposit + $this->case->trade_in_amount) ,2);
        $return_data['Required Loan Amount']        = "$ ".$required_loan_amount;
        $return_data['Total Bank Fees']             = "$ ".number_format($total_bank_fees,2);
        $return_data['Origination Fee']             = "$ ".number_format($origination_fee,2);
        $return_data['Total Amount Financed']       = "$ ".number_format($total_amount_fee,2);
        $return_data['Preferred Supplier Type']     = $this->case->sale_type;
        $return_data['Have found the asset?']       = ($this->bid->client_found_asset == 1) ? "Yes" : "No";
        $return_data['Vehicle Preference Type']     = $this->bid->asset_preference_type;
        $return_data['loan_product']                = $this->case->loan_product;
        
        return $return_data;
    }
    
    private function getDateFormat($date)
    {
        if($date!=null)
            return DateTime::createFromFormat('d/m/Y', $date)->format('d M Y');
        else
            return $date;
    }
    
    private function validateDate($date, $format = 'Y-m-d')
    {
        $d = DateTime::createFromFormat($format, $date);
        // The Y ( 4 digits year ) returns TRUE for any integer with any number of digits so changing the comparison from == to === fixes the issue.
        return $d && $d->format($format) === $date;
    }

} 

?>