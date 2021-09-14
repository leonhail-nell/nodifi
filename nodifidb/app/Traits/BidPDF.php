<?php

namespace App\Traits;

use App\Http\Controllers\SalesforceDataController;
use App\Models\Application\Application;
use App\Models\Application\Kind;
use App\User;

use App\Http\Helpers\SalesforceApi\SalesforceException;

use App\Http\Helpers\BidPDFHelpers as Helpers;

use Carbon\Carbon;

use DateTime;
use Exception;

trait BidPDF
{
    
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
        $people = $application->people()->has('parentParts')->get();
        
        foreach ($people as $person) {
            
            $primary_address = $person->occupancies()
                                        ->where('occupancy_situation','Current')
                                        ->first()->address()->first();
                                        
            if($person->isNonBorrorwer()){
                $borrower['non-borrower'][] =  [
                            'firstname' => $person->first_name, 
                            'lastname' => $person->last_name,
                            'address' => self::getAddress($primary_address)
                            ];
            } else {
                $borrower['borrower'][] =  [
                            'firstname' => $person->first_name, 
                            'lastname' => $person->last_name,
                            'address' => self::getAddress($primary_address)
                            ];
            }
            
        }

        return $borrower;

    }
    
    private static function getIncomeData($income)
    {
        $data = array();
        $kind = $income->kind()->first();
        
        if($kind->id ==  "12-23"){ // for No Income
            
            $data['type']        = Helpers::getKindNames($income);
            $data['situation']   = $income->no_income_reason;
            $data['amount']      = 0;
            
        } else {
            
            $data['type']        = Helpers::getKindNames($income);
            $data['situation']   = $income->employment_situation;
            $data['amount']      = $income->net_monthly_amount;
        
        }
        
        return $data;
    }
    
    public static function getIncomes($application)
    {
        $people = $application->people()->has('parentParts')->get();
        $primaryPerson = $application->primaryApplicant()->first_name;
        $total_income = 0;
        foreach ($people as $key => $person) {
            
            $applicantName = $person->first_name;
            $return_data[$applicantName] = array();
            $incomes = $person->incomes()
                               ->where('income_situation','!=','Previous')
                               ->get();
            foreach ($incomes as $income) {
                
                if(Helpers::isNotShared($income,$return_data[$primaryPerson])){
                    $data = self::getIncomeData($income);
                    
                    // $amount = ($data['type'] == "Self-Employed") ? ($data['amount']/12) : $data['amount'];
                    $amount = $data['amount'];
                   
                    $inc = [
                        "Type"        => $data['type'],
                        "Who"         => $applicantName,
                        "Frequency"   => "Monthly",
                        "Amount"      => "$ ".number_format($amount,2)
                    ];
                    $total_income += $amount;
                    $return_data[$applicantName][$income->id] = $inc;
                } else {
                    $return_data[$primaryPerson][$income->id]['Who'] = $primaryPerson.", ".$applicantName;
                }
            }
            
            if(empty($return_data[$applicantName]))
                unset($return_data[$applicantName]);
            
        }
        
        $return_data['Monthly Total'] = "$ ".number_format($total_income,2);
        
        return $return_data;
    }
     
    public static function getExpenses($application)
    {
        $expenses = $application->expenses()->get();
        
        $return_data = array();
        $total_expense = 0;
        
        $convertedExpenses = self::convertWeeklyToMonthlyExpenses($expenses->toArray());
        $mergedExpenses = self::getSumLivingExpensesData($convertedExpenses);
            
        foreach ($mergedExpenses as $key => $value) {
            $exp = [
                "Type"      => $key,
                "Amount"    => "$ ".number_format($value,2)
            ];
            
            $total_expense += $value;
            array_push($return_data,$exp);
        }
            
        
        $return_data['Monthly Total'] = "$ ".number_format($total_expense,2);
        
        // dd($return_data);
        
        return $return_data;
        
    }
    
    private static function getSumLivingExpensesData($expenses){
        
        $data = array();
        $excluded_field = ['id','created_at','updated_at','application_id','address_id','kind_id','expense_group','payment_amount','payment_frequency','financial_institution','other_institution','to_be_paid_out','pivot','expenseable_id','expense_id','expenseable_type'];
        
        array_walk_recursive($expenses, function($item, $key) use (&$data, &$excluded_field){
            if( !in_array($key,$excluded_field) ){
                $key = Helpers::sanitizeKeys($key,true);
                $data[$key] = isset($data[$key]) ?  $item + $data[$key] : $item;
            }  
        });
        
        // dd($data);
        
        return $data;
        
    }
    
    private static function convertWeeklyToMonthlyExpenses($expenses){
        
        return array_map(function($expense) {
            
            if($expense["payment_frequency"] == "Weekly"){
                $expense["living_food_and_clothing"]     = $expense["living_food_and_clothing"] * 4;
                $expense["living_transport"]             = $expense["living_transport"] * 4;
                $expense["living_utilities_and_rates"]   = $expense["living_utilities_and_rates"] * 4;
                $expense["living_lifestyle"]             = $expense["living_lifestyle"] * 4;
                $expense["living_tv_and_communications"] = $expense["living_tv_and_communications"] * 4;
                $expense["living_child_care_fees"]       = $expense["living_child_care_fees"] * 4;
                $expense["living_family_maintenance"]    = $expense["living_family_maintenance"] * 4;
                $expense["living_insurance"]             = $expense["living_insurance"] * 4;
                $expense["living_education"]             = $expense["living_education"] * 4;
                $expense["living_other_living_expenses"] = $expense["living_other_living_expenses"] * 4;
            }
            
            return $expense;
        
        }, $expenses);
        
    }
    
    public static function getAssets($application)
    {
        $people = $application->people()->has('parentParts')->get();
        $primaryPerson = $application->primaryApplicant()->first_name;
        $total_asset = 0;
        foreach ($people as $person) {
            $applicantName = $person->first_name;
            $return_data[$applicantName] = array();
            $assets = $person->assets()->get();
            
            foreach ($assets as $asset) {
                if(Helpers::isNotShared($asset,$return_data[$primaryPerson])){
                    $ass = [
                        "Type"      => Helpers::getKindNames($asset),
                        "Who"       => $applicantName,
                        "Value"     => "$ ".number_format($asset->asset_value,2)
                    ];
                    $total_asset += $asset->asset_value;
                    $return_data[$applicantName][$asset->id] = $ass;
                } else {
                    $return_data[$primaryPerson][$asset->id]['Who'] = $primaryPerson.", ".$applicantName;
                }
            }
            
            if(empty($return_data[$applicantName]))
                unset($return_data[$applicantName]);
            
        }
        
        $return_data['Total'] = "$ ".number_format($total_asset,2);
        
        return $return_data;
    }
    
    public static function getLiabilities($application)
    {
        $people = $application->people()->has('parentParts')->get();
        $primaryPerson = $application->primaryApplicant()->first_name;
        $total_amount_owing = 0;
        $total_credit_limit = 0;
        $total_monthly_payment = 0;
        
        foreach ($people as $person) {
            $applicantName = $person->first_name;
            $return_data[$applicantName] = array();
            $liabilities = $person->liabilities()->get();
            
            foreach ($liabilities as $liability) {
                
                if(Helpers::isNotShared($liability,$return_data[$primaryPerson])){
                    
                    $monthly_expenses = self::getSumMonthlyTotalExpense($liability);
                    
                    $data = [
                        "Type"                      => Helpers::getKindNames($liability),
                        "Who"                       => $applicantName,
                        "Financial Institution"     => $liability->financial_institution,
                        "Amount Owing"              => "$ ".number_format($liability->amount_owing,2),
                        "Credit Limit"              => "$ ".number_format($liability->credit_limit,2),
                        "Monthly Payment"           => "$ ".number_format($monthly_expenses,2),
                        "TBPO"                      => $liability->to_be_paid_out
                    ];
                    
                    if($liability->to_be_paid_out != "Yes"){
                        $total_amount_owing += $liability->amount_owing;
                        $total_credit_limit += $liability->credit_limit;
                        $total_monthly_payment += $monthly_expenses;
                    }
                    
                    $return_data[$applicantName][$liability->id] = $data;
                } else {
                    $return_data[$primaryPerson][$liability->id]['Who'] = $primaryPerson.", ".$applicantName;
                }
            
            }
            
            if(empty($return_data[$applicantName]))
                unset($return_data[$applicantName]);
            
        }
        
        $return_data['Total Amount Owing'] = "$ ".number_format($total_amount_owing,2);
        $return_data['Total Credit Limit'] = "$ ".number_format($total_credit_limit,2);
        $return_data['Monthly Total Expense'] = "$ ".number_format($total_monthly_payment,2);
        
        // dd($return_data);
        
        return $return_data;
    }
    
    private static function getSumMonthlyTotalExpense($liability)
    {
        $expLiabilities = $liability->expenses()->get();
        $total = 0;
        
        foreach ($expLiabilities as $expense) {
            $total += $expense->payment_amount;
        }
        
        return $total;
        
    }

    public static function getBorrowerSummary($application)
    {  
        $people = $application->people()->has('parentParts')->get();
        
        foreach ($people as $person) {
            
            if(!$person->isNonBorrorwer()){
                $occupancies = $person->occupancies()
                                  ->orderBy('start_date','desc')->get();
                $incomes = $person->incomes()->get();
                $name = $person->first_name . ' ' . $person->last_name;
                
                $borrower[$name]['is_nonBorrower'] = $person->isNonBorrorwer();
                $borrower[$name]['personal_details'] = [
                    'name' => $name,
                    'dob' => Helpers::getDateFormat($person->date_of_birth),
                    'gender' => $person->gender,
                    'marital_status' => $person->marital_status,
                ];

                $borrower[$name]['identification'] = [
                    'drivers_licence_number' => $person->drivers_licence_number,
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
                    $date = ($residential_status == "Current") ? Helpers::getDateFormat($occupancy->start_date) : Helpers::getDateFormat($occupancy->start_date) . ' - ' . Helpers::getDateFormat($occupancy->end_date);

                    $borrower[$name]['address_history'][] = ['address' => self::getAddress($address), 'date' => $date, 'status' => $residential_status];
                }

                //employment history
                $incomes = $person->incomes()->orderBy('start_date','desc')->get();
                
                $borrower[$name]['employment_history'] = Helpers::getDataArrayFormat('situation');

                foreach ($incomes as $income) {

                    // $address = $income->address()->first();
                    
                    $from = null;
                    
                    switch($income->income_situation){
                        case "Current":
                        case "Secondary":
                            $from = Helpers::getDateFormat($income->start_date) . " - " . $income->income_situation;
                        break;
                        
                        default:
                            $from = Helpers::getDateFormat($income->start_date) . " - " . Helpers::getDateFormat($income->end_date);
                        break;
                            
                    }
                    

                    $borrower[$name]['employment_history'][$income->income_situation][] = 
                    [
                    'record_type' => Helpers::getKindNames($income), 
                    'job_title' => $income->job_title, 
                    'employer_name' => $income->employer_name, 
                    'from' => $from, 
                    'employment_situation' => $income->income_situation,
                    'employer_job_status' => $income->employment_job_status,
                    // 'address' => [
                    //         (!empty($address)) ? self::getAddress($address) : null // NOTE: PAYG Income has no address
                    //     ]
                    ];

                }    
            }
            
        }

        // dd($borrower);

        return  $borrower;

    }
    
    private static function getBrokerId($application)
    {
        $user = $application->creator()->first();
        
        try {
            
            $salesforce = new SalesforceDataController();

            $broker = $salesforce::fetchBrokerContactById($user->username);
            $brokerId = $broker[0]->Id;
            
            return $brokerId;
            
        } catch (Exception $e) {
            
            throw new SalesforceException("Bid generation failed. Salesforce relationship not found for user.",404);
            
        }
        
    }


    public static function getBrokerDetails($application)
    {
        $salesforce = new SalesforceDataController();
        $brokerId = self::getBrokerId($application);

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
        $people = $application->people()->has('parentParts')->get();
        
        $return_data = array();
        $clients = array();
        
        foreach ($people as $person) {
            if(!$person->isNonBorrorwer())
                array_push($clients,$person->first_name);
        }
        
        $return_data['Client Name'] = implode(" and ", $clients);
        
        $salesforce = new SalesforceDataController();
        $brokerId = self::getBrokerId($application);

        $brokerData = $salesforce->fetchReferralCompanyContactById($brokerId);
        $associatedAccount = $salesforce->fetchAccountById($brokerData[0]->Associated_Account__c);
        
        $return_data['Broker Name'] = (isset($associatedAccount[0]->Name)) ? $associatedAccount[0]->FirstName . " " . $associatedAccount[0]->LastName : "" ;
        $return_data['Broker Mobile'] = (isset($brokerData[0]->Contact_Mobile1__c)) ? $brokerData[0]->Contact_Mobile1__c : "";
        
        return $return_data;
    }
    
    public static function getYourGoals($application)
    {
        $return_data = array();
        $year = $make = $model = "";
        $loan = $application->loan()->first();
        $kind = $loan->kind()->first();
        
        if($kind->name == "Individual" && $loan->personal_loan_reason != null){
            $return_data['What are you looking to do?'] = "Obtain an unsecured personal loan";
            $return_data['Immediate Goals and Objectives'] = "Borrow $ ".number_format($loan->lead_loan_amount,2)." for ".$loan->personal_loan_reason.", without any security being provided.";
        } else {
            if($kind->name == "Individual"){
				$purchases = $application->purchases()->first();
                if (!empty($purchases)) {
                    $year = $purchases->year;
                    $make = $purchases->make;
                    $model = $purchases->model;
                }
                $return_data['What are you looking to do?'] = "Obtain a secured loan for personal use";
                $return_data['Immediate Goals and Objectives'] = "Borrow $ ".number_format($loan->lead_loan_amount,2)." to purchase a ".$year." ".$make." ".$model;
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
        $return_data['Budgeted Payment Amount'] ="$ ". number_format($loan->budgeted_payment_amount,2);
        $return_data['Repayment Frequency'] = $loan->requested_payment_frequency;
        $return_data['Preferred Loan Term'] = $loan->quoted_term_months." months";
        $return_data['Balloon Amount'] = "$ ".number_format($loan->quoted_balloon,2);
        $return_data['Additional Payments'] = $bid->client_additional_payments;
        $return_data['When do you need the money/vehicle'] = $bid->client_settlement;
        $return_data['Private sale/dealership sale'] = $loan->sale_type;
        $return_data['Rate your priorities'] = $bid->customer_priorities_ratings;
        $return_data['Other priorities'] = $bid->other_priorities;
        
        return $return_data;
    }
    
    public static function getFullTransparencyP1($application)
    {
        $return_data = array();
        $bid = $application->bid()->first();
        $loan = $application->loan()->first();
        $bidLender = $bid->bidLenders()
                            ->where('lender_type','Primary')
                            ->first();
                            
        $orignation_fee = $bidLender->origination_fee;
        $return_data['Origination Fee'] = "$ ".number_format($orignation_fee,2);
        
        $brokerDetails = self::getBrokerDetails($application);
        
        $return_data['Business Name'] = $brokerDetails['legal_entity_name'];
        
        return $return_data;
    }
    
    public static function getFullTransparencyP2($application)
    {
        $return_data = array();
        $bid = $application->bid()->first();
        $loan = $application->loan()->first();
        $bidLender = $bid->bidLenders()
                            ->where('lender_type','Primary')
                            ->first();
            
        $setup_risk_fees = $bidLender->risk_fee + $bidLender->establishment_fee;
        $ppsr_fee = $bidLender->ppsr_fee;
        $total_bank_fees = ($bidLender->risk_fee + $bidLender->ppsr_fee + $bidLender->establishment_fee);
        $credit_available_after = number_format($bidLender->required_loan_amount,2);
        $monthly_afk = $bidLender->monthly_account_fee;
        $origination_fee = $bidLender->origination_fee;
        $broker_from_comm_inc_gst = $bidLender->brokerage_commission_from;
        $broker_to_comm_inc_gst = $bidLender->brokerage_commission_to;
        
        $return_data['Setup and Risk Fees']              = "$ ".number_format($setup_risk_fees,2);
        $return_data['PPSR Fee']                         = "$ ".number_format($ppsr_fee,2);
        $return_data['Total Bank Fees']                  = "$ ".number_format($total_bank_fees,2);
        $return_data['Credit available after all fees']  = "$ ".$credit_available_after;
        $return_data['Monthly AKF']                      = "$ ".number_format($monthly_afk,2);
        $return_data['Origination Fee']                  = "$ ".number_format($origination_fee,2);
        $return_data['Brokerage Commission From']        = "$ ".number_format($broker_from_comm_inc_gst,2);
        $return_data['Brokerage Commission To']          = "$ ".number_format($broker_to_comm_inc_gst,2);
        $return_data['Partner Name']                     = $bid->referral_partner_name;
        $return_data['Referral Fee Estimate']            = "$ ".number_format($bid->referral_fee_estimate,2);
        
        
        return $return_data;
    }
    
    public static function getHowWeCalculated($application)
    {
        $return_data = array();
        $bid = $application->bid()->first();
        $loan = $application->loan()->first();
        $purchases = $application->purchases()->first();
        $bidLender = $bid->bidLenders()
                            ->where('lender_type','Primary')
                            ->first();
            
        $required_loan_amount = number_format($bidLender->required_loan_amount,2);
        $total_bank_fees = ($bidLender->risk_fee + $bidLender->ppsr_fee + $bidLender->establishment_fee);
        $origination_fee = $bidLender->origination_fee;
        $total_amount_fee = ($bidLender->required_loan_amount + $total_bank_fees + $origination_fee);
        
        if(!empty($purchases)) {
	        $return_data['Purchase & Payout Amount']    = "$ ".number_format( ($purchases->purchase_price + $purchases->payout_amount) ,2);
	        $return_data['Deposit & Trade in Amount']   = "$ ".number_format( ($purchases->cash_deposit + $purchases->trade_in_amount) ,2);
        } else {
	        $return_data['Purchase & Payout Amount'] = "$ 0";
	        $return_data['Deposit & Trade in Amount'] = "$ 0";
	    }
        $return_data['Required Loan Amount']        = "$ ".$required_loan_amount;
        $return_data['Total Bank Fees']             = "$ ".number_format($total_bank_fees,2);
        $return_data['Origination Fee']             = "$ ".number_format($origination_fee,2);
        $return_data['Total Amount Financed']       = "$ ".number_format($total_amount_fee,2);
        $return_data['Preferred Supplier Type']     = $loan->sale_type;
        $return_data['Have found the asset?']       = ($bid->client_found_asset == 1) ? "Yes" : "No";
        $return_data['Vehicle Preference Type']     = $bid->asset_preference_type;
        
        return $return_data;
    }
    
    private static function getOwnership($application)
    {
        $people = $application->people();
        
        return ($people->count()>1) ? "Joint" : $people->first()->first_name;
    }
    
    private static function getLoanProductName($application)
    {
        $loan = $application->loan()->first();
        $kind = $loan->kind()->first();
        
        return ($kind->name == "Individual" && $loan->personal_loan_reason != null) ? "Personal Loan" : "Consumer Asset";
    }

} 

?>