<?php

namespace App\Traits;

use App\Http\Controllers\SalesforceDataController;
use App\Models\Application\Application;
use App\Models\Application\Kind;
use App\User;

use Carbon\Carbon;

use DateTime;

trait BidPDF
{
    public function __construct()
    {
        $this->loan             = $this->application->loan()->first();
        $this->purchases        = $this->application->purchases()->get();
        
        $this->primaryApplicant = $this->application->primaryApplicant();
        
        

    }

    private static function getAddress($address)
    {
        return $address->street_number . ' ' .
            $address->street_name . ' ' .
            $address->street_type . ' ' .
            $address->suburb . ' ' .
            $address->state . ' ' .
            $address->country;
    }

    public static function getApplicants($application)
    {
        $people = $application->people()->get();
        
        foreach ($people as $person) {
            
            $primary_address = $person->occupancies()
                                        ->where('occupancy_situation','Current')
                                        ->first()->address()->first();

            $borrower[] =  ['firstname' => $person->first_name, 
                            'lastname' => $person->last_name,
                            'address' => self::getAddress($primary_address)
                            ];
        }

        return $borrower;

    }
    
    private static function getIncomeData($income)
    {
        $data = array();
        $kind = $income->kind()->first();
        
        if(!empty($kind)){
            switch($kind->name){
                case "PAYG Employment":
                    $data['type']        = $kind->name;
                    $data['situation']   = $income->employment_situation;
                    $data['amount']      = $income->net_standard_pay;
                break;
                case "Self-Employed":
                    $data['type']        = $kind->name;
                    $data['situation']   = $income->employment_situation;
                    $data['amount']      = $income->profit_before_tax_annual;
                break;
                default:
                    $data['type']        = $kind->name;
                    $data['situation']   = $income->employment_situation;
                    $data['amount']      = $income->net_monthly_amount;
                break;
            }
        } else {
            $data['type']        = $income->sf_record_type;
            $data['situation']   = $income->no_income_reason;
            $data['amount']      = 0;
        }
        
        
       
        
        return $data;
    }
    
    public static function getIncomes($application)
    {
        $people = $application->people()->get();
        $total_income = 0;
        foreach ($people as $key => $person) {
            
            $applicantName = $person->first_name;
            $return_data[$applicantName] = array();
            $incomes = $person->incomes()
                               ->where('income_situation','!=','Previous')
                               ->get();
            foreach ($incomes as $income) {
                
                $data = self::getIncomeData($income);
                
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
     
    // public static function getExpenses($application)
    // {
    //     $person = $application->primaryApplicant();
    //     $expenses = $people->expenses()->get();
    //     $return_data = array();
    //     $total_expense = 0;
        
    //     foreach ($expenses as $key => $expense) {
            
    //         $expenses['Food & Clothing']       = $expense->living_food_and_clothing;
    //         $expenses['Transport']             = $expense->living_transport;
    //         $expenses['Utilities & Rates']     = $expense->living_utilities_and_rates;
    //         $expenses['Lifestyle']             = $expense->living_lifestyle;
    //         $expenses['TV & Communications']   = $expense->living_tv_and_communications;
    //         $expenses['Child Care Fees']       = $expense->living_child_care_fees;
    //         $expenses['Family Maintenance']    = $expense->living_family_maintenance;
    //         $expenses['Insurance']             = $expense->living_insurance;
    //         $expenses['Education']             = $expense->living_education;
    //         $expenses['Other Living Expense']  = $expense->living_other_living_expense;
            
    //         $exp[$expense->expense_group] = [
    //             "Type"      => $key,
    //             "Ownership" => self::getOwnership($application),
    //             "Frequency" => "Monthly",
    //             "Amount"    => "$ ".number_format($expense,2)
    //         ];
    //         $total_expense += $expense;
    //         array_push($return_data,$exp);
    //     }
        
    //     $return_data['Monthly Total'] = "$ ".number_format($total_expense,2);
        
    //     return $return_data;
        
    // }
    
    public static function getAssets($application)
    {
        $people = $application->people()->get();
        $total_asset = 0;
        foreach ($people as $person) {
            $applicantName = $person->first_name;
            $return_data[$applicantName] = array();
            $assets = $person->assets()->get();
            
            foreach ($assets as $asset) {
                $kind = $asset->kind()->first();
                $ass = [
                    "Type"        => $kind->name,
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
    
    public static function getLiabilities($application)
    {
        $people = $application->people()->get();
        
        $total_liability = 0;
        foreach ($people as $person) {
            $applicantName = $person->first_name;
            $return_data[$applicantName] = array();
            $liabilities = $person->liabilities()->get();
            
            foreach ($liabilities as $liability) {
                
                $data = self::getLiabilityData($liability);
                // $total_liability += $data['monthly_payment'];
                // unset($data['monthly_payment']);
                array_push($return_data[$applicantName],$data);
                
            }
            
        }
        
        // $return_data['Monthly Total'] = "$ ".number_format($total_liability,2);
        
        return $return_data;
    }
    
    private static function getLiabilityData($liability)
    {
        $data = array();
        $excluded_field = ['id','created_at','updated_at','application_id','kind_id','end_date'];
        
        $currency_field = ['amount_financed','amount_owing','credit_limit'];
        $rate_field = ['interest_rate']; // NOTE: perpercentage_owned => amount_owing?
        
        $data['Type'] = $liability->kind()->first()->name;
        // $data['monthly_payment'] = $liability->kind()->first()->name; // NOTE: clarify relationship of liabilities to people and to expense
        
        foreach ($liability->toArray() as $field => $value) {
            
            if( !in_array($field,$excluded_field) ){
                
                $field = ($field == 'financial_institution') ? 'lender' : $field;
                
                if( in_array($field, array_merge($currency_field,$rate_field) ) && is_null($value) ){
                    $value = 0;
                }
                
                $label = self::sanitizeKeys($field);
                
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

    public static function getBorrowerSummary($application)
    {  
        $people = $application->people()->get();
        
        foreach ($people as $person) {
            
            $occupancies = $person->occupancies()->orderBy('start_date','desc')->get(); // NOTE: will clarify for the Primary Address
            $incomes = $person->incomes()->get();
            $name = $person->first_name . ' ' . $person->last_name;

            $borrower[$name]['personal_details'] = [
                'name' => $name,
                'dob' => self::getDateFormat($person->date_of_birth),
                'gender' => $person->gender,
                'marital_status' => $person->marital_status,
            ];

            $borrower[$name]['identification'] = [
                'drivers_licence_number' => $person->drivers_licence_card_number,
                // 'bank_account' => $this->case->bank_account_number,
                'bank_account' => null,
            ];

            $borrower[$name]['contact'] = [
                'home' => $person->other_phone,
                'business' => '',
                'mobile' => $person->mobile_phone,
                'email' => $person->email,
            ];

            $borrower[$name]['citizenship'] = [
                'citizenship' => $person->primary_country_of_citizenship,
                'visa' => $person->visa,
            ];

            $borrower[$name]['dependants'] = [
                'dependants' => $person->age_of_dependants,
            ];

            foreach ($occupancies as $occupancy) {
                
                $address = $occupancy->address()->first();
                
                $residential_status = $occupancy->occupancy_situation;
                $date = self::getDateFormat($occupancy->date_start);

                $borrower[$name]['address_history'][] = ['address' => self::getAddress($address), 'date' => $date, 'status' => $residential_status];
            }

            //employment history
            $incomes = $person->incomes()->get();

            foreach ($incomes as $income) {

                $address = $income->address()->first();

                $borrower[$name]['employment_history'][] = 
                [
                'record_type' => $income->kind()->first()->name, 
                'job_title' => $income->job_title, 
                'employer_name' => $income->employer_name, 
                'start_date' => self::getDateFormat($income->start_date), 
                'end_date' => self::getDateFormat($income->end_date), 
                'employment_situation' => $income->income_situation,
                'employer_job_status' => $income->employment_job_status,
                'address' => [
                        (!empty($address)) ? self::getAddress($address) : null // NOTE: will clarify if PAYG Income has no address
                    ]
                ];

            }
            
        }

        // dd($borrower);

        return  $borrower;

    }
    
    private static function sanitizeKeys($data)
    {
        $data = str_replace("_"," ",$data);
        $data = ucwords($data);
        
        return $data;
    }
    
    private static function getBrokerId()
    {
        // $loanapp = $this->loans;
        // $loanappCase = $this->case;
        // $salesforce = new SalesforceDataController();

        // $brokerId = $loanappCase->connective_broker_lookup;
        // /*if ($loanappCase->connective_broker_lookup == '') {
        //     $brokerId = $loanappCase->introducer_support_lookup; 
        // }*/
        // if (empty($brokerId)) {
        //     // get the broker details of user_id of loanapp
        //     $user = $loanapp->user;
            
        //     if ($user->is_referral_contact == 1) {

        //         if($loanapp->supported_broker_mercury_id != null || !empty($loanapp->supported_broker_mercury_id))
        //         {
        //             $supported_broker = User::find($loanapp->supported_broker_mercury_id);
        //             $brokerId = $supported_broker->sf_relationship_id;

        //         }else{

        //             $brokerId = $user->sf_relationship_id;
        //         }
                
        //     } else {
        //         $mercury_id = $user->mercury_id;
        //         //query to SF to get the partner id
        //         $boltBroker = $salesforce::fetchBrokerContactById($mercury_id);
        //         $brokerId = $boltBroker[0]->Id;
        //     }
        // }
        
        $brokerId = "a4F2N0000013z2RUAQ";
        
        return $brokerId;
    }


    public static function getBrokerDetails()
    {
        $salesforce = new SalesforceDataController();
        $brokerId = self::getBrokerId();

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
    
    public static function getYourBroker($application)
    {
        $people = $application->people()->get();
        
        $return_data = array();
        $clients = array();
        
        foreach ($people as $person) {
            array_push($clients,$person->first_name. " " . $person->last_name);
        }
        
        $return_data['Client Name'] = implode(" and ", $clients);
        
        $salesforce = new SalesforceDataController();
        $brokerId = self::getBrokerId(); // NOTE: will clarify this to Dave

        $brokerData = $salesforce->fetchReferralCompanyContactById($brokerId);
        $associatedAccount = $salesforce->fetchAccountById($brokerData[0]->Associated_Account__c);
        
        $return_data['Broker Name'] = (isset($associatedAccount[0]->Name)) ? $associatedAccount[0]->Name : "" ;
        $return_data['Broker Mobile'] = (isset($brokerData[0]->Contact_Mobile1__c)) ? $brokerData[0]->Contact_Mobile1__c : "";
        
        return $return_data;
    }
    
    public static function getYourGoals($application)
    {
        $return_data = array();
        $loan = $application->loan()->first();
        $purchases = $application->purchases()->first(); // NOTE: will clarify this to Dave
        $kind = $loan->kind()->first();
        
        if($kind->name == "Individual" && $loan->personal_loan_reason != null){
            $return_data['What are you looking to do?'] = "Obtain an unsecured personal loan";
            $return_data['Immediate Golas and Objectives'] = "Borrow $ ".number_format($loan->lead_loan_amount,2)." for ".$loan->personal_loan_reason.", without any security being provided.";
        } else {
            if($kind->name == "Individual"){
                $return_data['What are you looking to do?'] = "Obtain a secured loan for personal use";
                $return_data['Immediate Goals and Objectives'] = "Borrow $ ".number_format($loan->lead_loan_amount,2)." to purchase a ".$purchases->year." ".$purchases->make." ".$purchases->model;
            }
        }
        
        return $return_data;
    }
    
    public static function getSelectedProduct($application, $lender_type=null)
    {
        $bid = $application->bid()->first();
        $return_data = array();

        $bidLender = $bid->bidLenders()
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
            $return_data['Alternative Summary'] = $bid->alternative_summary;
        
        return $return_data;
    }
    
    public static function getRationaleRecommendation($application)
    {
        $bid = $application->bid()->first();
        $return_data = array();
        
        $return_data['Costs'] = $bid->recommendation_cost;
        $return_data['Your Stated Priorities'] = $bid->recommendation_priorities;
        $return_data['Your Stated Needs and Objectives'] = $bid->recommendation_needs_objectives;
        $return_data['Your Personal Circumstances'] = $bid->recommendation_circumstances;
        $return_data['Other'] = $bid->recommendation_other;
        
        return $return_data;
    }
    
    public static function getLoanPreferences($application)
    {
        $bid = $application->bid()->first();
        $loan = $application->loan()->first();
        $kind = $loan->kind()->first();
        $return_data = array();
        
        $return_data['Lender Preference'] = $bid->client_lender_preference;
        $return_data['Why this Lender?'] = $bid->why_this_lender;
        $return_data['Budgeted Payment Amount'] ="$ ". number_format($bid->client_budgeted_monthly_repayment,2);
        $return_data['Repayment Frequency'] = $loan->requested_payment_frequency;
        $return_data['Preferred Loan Term'] = $loan->quoted_term_months." months";
        $return_data['Balloon Amount'] = "$ ".number_format($loan->quoted_balloon,2);
        $return_data['Additional Payments'] = $bid->client_additional_payments;
        $return_data['When do you need the money/vehicle'] = $bid->client_settlement;
        $return_data['Private sale/dealership sale'] = $loan->sale_type;
        $return_data['Rate your priorities'] = json_decode($bid->customer_priorities_ratings,true);
        $return_data['Other priorities'] = $bid->other_priorities;
        $return_data['loan_product'] = self::getLoanProductName($kind->name, $loan->personal_loan_reason);
        
        return $return_data;
    }
    
    // public function getFullTransparencyP1()
    // {
    //     $return_data = array();
        
    //     if(!$this->case->quoted_primary_lender_not_shown && !empty($this->quotes)){
            
    //         $selected_lender = $this->quotes->selected_lender;
    //         $results = json_decode($this->quotes->results,true);
    //         $results['lenders'] = $results['lenders'][$selected_lender];
            
    //         $orignation_fee = $results['lenders']["actual_payment"]["Broker Fee"];
            
    //     } else {
            
    //         $bidLender = $this->bid->bidLender()
    //                         ->where('lender_type','Primary')
    //                         ->first();
                            
    //         $orignation_fee = $bidLender->origination_fee;
    //     }
        
        
    //     $return_data['Origination Fee'] = "$ ".number_format($orignation_fee,2);
        
    //     $brokerDetails = $this->getBrokerDetails();
        
    //     $return_data['Business Name'] = $brokerDetails['legal_entity_name'];
    //     $return_data['loan_product'] = $this->case->loan_product;
        
    //     return $return_data;
    // }
    
    // public function getFullTransparencyP2()
    // {
    //     $return_data = array();
        
    //     if(!$this->case->quoted_primary_lender_not_shown && !empty($this->quotes->results)){
            
    //         $selected_lender = $this->quotes->selected_lender;
    //         $results = json_decode($this->quotes->results,true);
    //         $results['lenders'] = $results['lenders'][$selected_lender];
            
    //         $setup_risk_fees = $results['lenders']['variables']['setup_risk_fee'];
    //         $ppsr_fee = $results['lenders']['variables']['ppsr'];
    //         $total_bank_fees = $results['lenders']["actual_payment"]["Bank Fees"];
    //         $credit_available_after = preg_replace("/[^0-9\.]/", "", $results['required_amount']);
    //         $monthly_afk = $results['lenders']["variables"]["monthly_account_fee"];
    //         $origination_fee = $results['lenders']["actual_payment"]["Broker Fee"];
    //         $broker_from_comm_inc_gst = $results['lenders']["base_rate_payment"]["Commission Inc GST"];
    //         $broker_to_comm_inc_gst = $results['lenders']["max_rate_payment"]["Commission Inc GST"];
            
    //     } else {
            
    //         $bidLender = $this->bid->bidLender()
    //                         ->where('lender_type','Primary')
    //                         ->first();
            
    //         $setup_risk_fees = $bidLender->risk_fee;
    //         $ppsr_fee = $bidLender->ppsr_fee;
    //         $total_bank_fees = ($bidLender->risk_fee + $bidLender->ppsr_fee + $bidLender->establishment_fee);
    //         $credit_available_after = number_format($bidLender->required_loan_amount,2);
    //         $monthly_afk = $bidLender->monthly_account_fee;
    //         $origination_fee = $bidLender->origination_fee;
    //         $broker_from_comm_inc_gst = $bidLender->brokerage_commission_from;
    //         $broker_to_comm_inc_gst = $bidLender->brokerage_commission_to;
            
    //     }
        
        
    //     // dd($results);
    //     $return_data['Setup and Risk Fees']              = "$ ".number_format($setup_risk_fees,2);
    //     $return_data['PPSR Fee']                         = "$ ".number_format($ppsr_fee,2);
    //     $return_data['Total Bank Fees']                  = "$ ".number_format($total_bank_fees,2);
    //     $return_data['Credit available after all fees']  = "$ ".$credit_available_after;
    //     $return_data['Monthly AKF']                      = "$ ".number_format($monthly_afk,2);
    //     $return_data['Origination Fee']                  = "$ ".number_format($origination_fee,2);
    //     $return_data['Brokerage Commission From']        = "$ ".number_format($broker_from_comm_inc_gst,2);
    //     $return_data['Brokerage Commission To']          = "$ ".number_format($broker_to_comm_inc_gst,2);
    //     $return_data['Partner Name']                     = $this->bid->referral_partner_name;
    //     $return_data['Referral Fee Estimate']            = "$ ".number_format($this->bid->referral_fee_estimate,2);
    //     $return_data['loan_product']                     = $this->case->loan_product;
        
        
    //     return $return_data;
    // }
    
    // public function getHowWeCalculated()
    // {
    //     $return_data = array();
        
    //     if(!$this->case->quoted_primary_lender_not_shown && !empty($this->quotes->results)){
            
    //         $selected_lender = $this->quotes->selected_lender;
    //         $results = json_decode($this->quotes->results,true);
    //         $results['lenders'] = $results['lenders'][$selected_lender];
            
    //         $required_loan_amount = preg_replace("/[^0-9\.]/", "", $results['required_amount']);
    //         $total_bank_fees = $results['lenders']["actual_payment"]["Bank Fees"];
    //         $origination_fee = $results['lenders']["actual_payment"]["Broker Fee"];
    //         $total_amount_fee = $results['lenders']["actual_payment"]["NAF"];
            
    //     } else {
            
    //         $bidLender = $this->bid->bidLender()
    //                         ->where('lender_type','Primary')
    //                         ->first();
            
    //         $required_loan_amount = number_format($bidLender->required_loan_amount,2);
    //         $total_bank_fees = ($bidLender->risk_fee + $bidLender->ppsr_fee + $bidLender->establishment_fee);
    //         $origination_fee = $bidLender->origination_fee;
    //         $total_amount_fee = ($bidLender->required_loan_amount + $total_bank_fees + $origination_fee);
            
    //     }
        
    //     $return_data['Purchase & Payout Amount']    = "$ ".number_format( ($this->case->vehicle_purchase_price + $this->case->payout_amount) ,2);
    //     $return_data['Deposit & Trade in Amount']   = "$ ".number_format( ($this->case->cash_deposit + $this->case->trade_in_amount) ,2);
    //     $return_data['Required Loan Amount']        = "$ ".$required_loan_amount;
    //     $return_data['Total Bank Fees']             = "$ ".number_format($total_bank_fees,2);
    //     $return_data['Origination Fee']             = "$ ".number_format($origination_fee,2);
    //     $return_data['Total Amount Financed']       = "$ ".number_format($total_amount_fee,2);
    //     $return_data['Preferred Supplier Type']     = $this->case->sale_type;
    //     $return_data['Have found the asset?']       = ($this->bid->client_found_asset == 1) ? "Yes" : "No";
    //     $return_data['Vehicle Preference Type']     = $this->bid->asset_preference_type;
    //     $return_data['loan_product']                = $this->case->loan_product;
        
    //     return $return_data;
    // }
    
    private static function getOwnership($application)
    {
        $people = $application->people();
        
        return ($people->count()>1) ? "Joint" : $people->first()->firstname;
    }
    
    private static function getLoanProductName($kindName, $loanReason)
    {
        return ($kindName == "Individual" && $loanReason != null) ? "Personal Loan" : "Consumer Asset";
    }
    
    private static function getDateFormat($date)
    {
        if($date!=null)
            return $date->format('d M Y');
        else
            return $date;
    }
    
    private static function validateDate($date, $format = 'Y-m-d')
    {
        $d = DateTime::createFromFormat($format, $date);
        // The Y ( 4 digits year ) returns TRUE for any integer with any number of digits so changing the comparison from == to === fixes the issue.
        return $d && $d->format($format) === $date;
    }

} 

?>