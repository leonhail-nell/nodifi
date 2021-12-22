<?php

namespace App\Nodifi\Lenders\NowFinance\Application;

use App\Http\Helpers\LenderHelpers;
use App\Models\Application\Application;
use App\Models\Application\LenderSub;
use App\Nodifi\Lenders\NowFinance\BaseApi;
use App\Nodifi\Lenders\Traits\NowFinance;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;

use Carbon\Carbon;


class Personal extends BaseApi
{

    use NowFinance;

    const LENDER_NAME = 'api-personal-now-finance';

    const LOAN_TYPE = 'personal';

    const LENDER_PREFIX = 'aux_now_finance_';
    
    private $application, $income, $loan, $primaryApplicant;
    
    protected function runLender()
    {
        
        $this->application = $this->data();
        $this->loan = $this->application->loan;
        $this->primaryApplicant = $this->application->primaryApplicant();
        $this->curr_occupancy = $this->getCurrentOccupancy($this->primaryApplicant->occupancies()->get());
        $this->curr_income = $this->getCurrentIncome($this->primaryApplicant->incomes()->get());
        
        $lenderSubs = $this->application->lenderSubs;
        $lenderSub = $lenderSubs->where('name', self::LENDER_NAME)->first();

        if (is_null($lenderSub) ) {

            $response = $this->postSubmitApp();
            
            $lenderSub = new LenderSub;
            $lenderSub->application()->associate($this->application);
            $lenderSub->application;
            $lenderSub->external_reference = $response['data']['pcr_id'] ?? null;
            $lenderSub->name = self::LENDER_NAME;
            $lenderSub->save();

        }

    }
    
    protected function postSubmitApp()
    {
        list($customerId,$hash) = $this->postAccessSeeker();
        
        dd($customerId,$hash);
        
        $endpoint  = config('services.'.$this->name.'.submit-app.url');
        $submitAppPayload = $this->prepareSubmitAppPayload($customerId,$hash);
        $this->setRequest($endpoint,$submitAppPayload);
        
        $response = $this->post($submitAppPayload);
        
        if (is_array($response)) {
            abort("400", $response['message']);
        }
        
        return json_decode($response, true);
        
    }
    
    protected function postAccessSeeker()
    {
        
        $endpoint  = config('services.'.$this->name.'.access-seeker.url');
        $accessSeekerPayload = $this->prepareAccessSeekerPayload();
        $this->setRequest($endpoint,$accessSeekerPayload);
        
        $response = $this->post($accessSeekerPayload);
        
        if (is_array($response)) {
            abort("400", $response['message']);
        }
        
        $accessSeeker = json_decode($response,true);
        
        return array($accessSeeker['data']['customerId'],$accessSeeker['data']['hash']);
            
    }
    
    protected function prepareAccessSeekerPayload()
    {
        
        $numOfDebts = $this->getNumberOfDebts($this->loan->personal_loan_reason);
        // $addresses = $this->getAddresses();
        
        return [
            "loan_purpose" => $this->enums['loan_purpose'][$this->loan->personal_loan_reason],
            "loan_amount" => $this->loan->lead_loan_amount,
            "term_in_months" => $this->loan->quoted_term_months,
            "billing_frequency" => $this->enums['billing_frequency'][$this->loan->requested_payment_frequency],
            "joint_application" => "0",

            "no_of_debts"=> $numOfDebts,

            "first_name" => $this->primaryApplicant->first_name,
            "middle_name" => $this->primaryApplicant->middle_name,
            "last_name" => $this->primaryApplicant->last_name,
            "dob" => Carbon::createFromFormat('Y-m-d H:i:s', $this->primaryApplicant->date_of_birth)->format('Y-m-d'),
            "gender" => $this->enums['gender'][$this->primaryApplicant->gender],
            "mobile_phone" => $this->primaryApplicant->mobile_phone,
            "email" => $this->primaryApplicant->email,
            
            "address" => "13, 12 testaddress ST 3112 asdfa VIC austrlia",
            "current_unit_number" => "13",
            "current_street_number" => "12",
            "current_street_name" => "testaddress",
            "current_street_type" => "ST",
            "current_postcode" => "3112",
            "current_suburb" => "asdfa",
            "current_state" => "VIC",
            "current_country" => "austrlia",
            "length_residence" => "100",
            "previous_unit_number" => "",
            "previous_street_number" => "",
            "previous_street_name" => "",
            "previous_street_type" => "",
            "previous_postcode" => "",
            "previous_suburb" => "",
            "previous_country" => "",
            "previous_address" => "",
            
            "residential_status" => $this->enums['residential_status'][$this->curr_occupancy->residential_situation],
            "marital_status" => $this->enums['marital_status'][$this->primaryApplicant->marital_status],
            "dependents" => $this->primaryApplicant->number_of_dependants,
            "employment_status" => $this->enums['employment_status'][$this->curr_income->employment_job_status],
            "primary_id_type" => $this->getPrimaryIdType($this->primaryApplicant),
            "passport_number" => $this->primaryApplicant->passport_number,
            "passport_expiry_date" => Carbon::createFromFormat('Y-m-d H:i:s', $this->primaryApplicant->passport_expiry)->format('Y-m-d'),
            "driver_licence_number" => $this->primaryApplicant->drivers_licence_number,
            "driver_licence_expires_at" => Carbon::createFromFormat('Y-m-d H:i:s', $this->primaryApplicant->drivers_licence_expiry)->format('Y-m-d'),
            "driver_licence_origin_state_code" => $this->enums['state'][$this->primaryApplicant->drivers_licence_state],
            
            "access_seeker_authorisation" => true,
            "secured_application" => "0"
        ];
    }
    
    protected function prepareSubmitAppPayload($customerId,$hash)
    {
        return [
            "customer_id"=> "$customerId",
            "hash"=> "$hash",

            "duration_months"=> "20",
            "job_description"=> "EmployerRole",
            "employer_name"=> "EmployerName",
            "employer_primary_contact_phone_number"=> "0404111111",
            "employer_australian_business_number"=> "11223491505",
            "other_employment_description"=> "Not Gainfully Employed",
            "previous_employment_status"=> "self_employed",
            "previous_other_employment_description"=> "",
            "previous_job_description"=> "",
            "previous_employer_name"=> "",
            "previous_employer_primary_contact_phone_number"=> "",
            "previous_employer_australian_business_number"=> "",
            "previous_duration_months"=> "",
            
            "income_after_tax"=> 4300,
            "income_frequency"=> "weekly",
            "other_income_after_tax"=> 0,
            "other_income_frequency"=> "",
            "other_income_description"=> "",
            "annual_bonus"=> 0,
            "sales_incentive_commission"=> 0,

            "general_wellbeing"=> 1,
            "residence_cost"=> 1,
            "transport_insurance"=> 1,
            "other_living_expenses"=> 1,

            "monthly_rental_repayments"=> 1231,
            "mortgage_repayment_periodic_amount"=> "0",

            "credit_card_limit"=> "0",
            "credit_card_balance"=> "0",
            "other_loan_repayment_periodic_amount"=> "0",
            "other_loan_current_balance"=> "0",
            "mortgage_current_balance"=> "0",

            "accuracy_acknowledgement"=> true,
            "privacy_consent_provided"=> true,
            "discretionary_expenses_acknowledgement"=> true,
            "electronic_communication_acknowledgement"=> true,
            "equifax_ve_acknowledgement"=> true,

            "partner_employed"=> 0,
            "accommodations_payed_by_partner"=> 0,
            "living_expenses_payed_by_partner"=> 1200
        ];
    }


}