<?php

namespace App\Nodifi\Lenders\NowFinance\Application;

use App\Http\Helpers\LenderHelpers;
use App\Models\Application\Application;
use App\Models\Application\LenderSub;
use App\Nodifi\Lenders\NowFinance\BaseApi;
use App\Nodifi\Lenders\Traits\NowFinance;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;


class Personal extends BaseApi
{

    use NowFinance;

    const LENDER_NAME = 'api-personal-now-finance';
    
    const NOW_FINANCE_INDIVIDUAL_SLUG = 'now-pl-submission-individual';
    const NOW_FINANCE_JOINT_SLUG = 'now-pl-submission-joint';

    const LOAN_TYPE = 'personal';

    const LENDER_PREFIX = 'aux_now_finance_';
    
    private $application, $income, $loan, $primaryApplicant, $occupancies, $liabilities, $expenses;
    
    private $isJointApplication;
    
    protected function runLender()
    {
        
        $this->application = $this->data();
        $this->calculation = $this->application->calculation;
        $this->loan = $this->application->loan;
        $this->primaryApplicant = $this->application->primaryApplicant();
        $this->applicants = $this->application->people()->has('parentParts')->get();
        $this->liabilities = $this->application->liabilities()->get();
        $this->expenses = $this->application->expenses()->get();
        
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
        
        $liabilities = $this->primaryApplicant->liabilities()->get();
        
        $numOfDebts = $this->getNumberOfDebts($this->loan->personal_loan_reason, $liabilities);
        $debtsDetails = ($numOfDebts > 0) ? $this->getDebtsDetails($liabilities) : [];
        $this->isJointApplication = ($this->calculation->application_type == "Consumer - Joint") ? 1 : 0;
        
        $applicantDetails = $this->getApplicantDetails($this->applicants, $this->enums);
        
        return array_merge($debtsDetails, $applicantDetails,[
            "loan_purpose" => $this->enums['loan_purpose'][$this->loan->personal_loan_reason],
            "loan_amount" => $this->loan->lead_loan_amount,
            "term_in_months" => $this->loan->quoted_term_months,
            "billing_frequency" => $this->enums['billing_frequency'][$this->loan->requested_payment_frequency],
            "joint_application" => $this->isJointApplication,

            "no_of_debts"=> $numOfDebts,
            
            "access_seeker_authorisation" => true,
            "secured_application" => "0"
        ]);
    }
    
    protected function prepareSubmitAppPayload($customerId,$hash)
    {
        
        $accommodationPayedByPartner = 0;
        $livingExpensesPayedByPartner = 0;
        
        $applicantEmployerDetails = $this->getApplicantEmployerDetails($this->applicants, $this->enums);
        
        $livingExpensesDetails = $this->getLivingExpensesDetails($this->expenses,$this->enums);
        $accomodationExpensesDetails = $this->getAccommodationExpensesDetails($this->liabilities,$this->enums);
        
        $auxExpenses = $this->application->auxExpenses()->get();
        $auxExpense = LenderHelpers::aux($auxExpenses, self::LENDER_PREFIX . 'expenses');
        
        $termGroup = ($this->isJointApplication) ? self::NOW_FINANCE_JOINT_SLUG : self::NOW_FINANCE_INDIVIDUAL_SLUG;
        
        $params = [
            'application' => $this->application,
            'term_group' => $termGroup,
            'term_slugs' => $this->termSlugs,
            'application_type' => ($this->isJointApplication) ? 'joint' : 'individual'
        ];
        
        $termCommitments = $this->getTermCommitments($params);
        
        dd($termsCommitments);
        
        if(!empty($auxExpense)){
            $accommodationPayedByPartner = (!empty($auxExpense->accommodations_payed_by_partner)) ? $auxExpense->accommodations_payed_by_partner : 0;
            
            $livingExpensesPayedByPartner = (!empty($auxExpense->living_expenses_payed_by_partner)) ? $auxExpense->living_expenses_payed_by_partner : 0;
        }
        
        return array_merge($applicantEmployerDetails,$livingExpensesDetails,$accomodationExpensesDetails,$termsCommitments,[
            "customer_id"=> "$customerId",
            "hash"=> "$hash",

            "partner_employed"=> 0,
            "accommodations_payed_by_partner"=> $accommodationPayedByPartner,
            "living_expenses_payed_by_partner"=> $livingExpensesPayedByPartner
        ]);
    }


}