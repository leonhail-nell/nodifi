<?php

namespace App\Nodifi\Services;

use App\Http\Helpers\JsonApi\Resources;
use App\Nodifi\Service;
use App\Http\Helpers\Nodifi\Api\ProxyHelpers;
use App\Http\Helpers\Tests\CommonHelpers;
use GuzzleHttp\Client;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class PlentiService extends Service {

    protected $name = 'plenti';
    private $logo = 'lender-logo-plenti';
    private $application;
    protected $allowedActions = ['update'];
    
    const CONFIG_PATH_WINDOWS   = 'resources\files\lookup\lenders\Plenti';
    const CONFIG_PATH_LINUX     = 'resources/files/lookup/lenders/Plenti';

    protected function runService() {
        
        $response = $this->getRate();
        
    }
    
    public function runQuote(){
        return $this->getRate();
    }
    
    protected function getRate(){
        
        $data = $this->data();
        $this->application = $data['record'];
        
        $this->quoteResponse = [
            'name' => ucfirst($this->name),
            'logo-class' => $this->logo,
            "supporting-docs" => [
                "Please check with lender."
            ],
            "quotable" => 'Yes',
            "actual-payment" => [],
            "variables" => [
                "ppsr" => 0,
                "monthly-account-fee" => 0,
                "setup-risk-fee" => 0
            ]
        ];
        
        $payload = $this->preparePayload();
        $validate = $this->getValidation($payload);
        
        if (!$validate->fails()) {
            $results = $this->callAPI($payload);
            
            if(!isset($results['code'])){
                $this->formatResponse($results);
            
                if(empty($this->quoteResponse['actual-payment'])){
                    Log::debug("Application ID: ".$this->application->id." | Plenti is not quotable.");
                    return false;
                } 
            } else {
                $this->quoteResponse['quotable'] = "No";
                $this->quoteResponse['status'] = $results;
            }
            
        } else {
            Log::debug("Application ID: ".$this->application->id." | Plenti unable to run: ".$validate->errors()->first());
            return false;
        }
        
        return $this->quoteResponse;
        
    }
    
    private function preparePayload(){
        
        $loan = $this->application->loan;
        $person = $this->application->primaryApplicant();
        $occupancy = ProxyHelpers::getCurrentOccupancy($person->occupancies()->get());
        $income = ProxyHelpers::getCurrentIncome($person->incomes()->get());
        $termInMonthsEmployment = ProxyHelpers::getTimeInEmploymentMonths($person->incomes()->get());
        
        return [
            'experience' => 'Standard',
            'applicant' => [
                'creditScore' => $person->comprehensive_credit_score
            ],
            'loan' => [
                'amount' => $loan->lead_loan_amount,
                'purpose' =>  $this->getEnumMapping($loan->personal_loan_reason, 'personal_loan_reason'),
                'securedLoan' => false
            ],
            'employment' => [
                'employmentType' =>  $this->getEnumMapping($income->employment_job_status, 'employment_job_status'),
                'years' => round(($termInMonthsEmployment/12)),
                'months' => round($termInMonthsEmployment),
                'isCurrent' => true
            ],
            'housing'=> [
                'ownershipStatus'=> $this->getEnumMapping($occupancy->residential_situation, 'residential_situation'),
            ],
            'extraFields'=> (object)[],
            'platform'=> 'Retail'
        ];
    }
    
    private function formatResponse($response){
        
        $response = json_decode($response,true);
        
        if(empty($response)){
            return null;
        }
        
        $applicationLoanTerm = $this->application->loan->quoted_term_months;
        $productQuotes = $response['productQuotes'];
        
        foreach ($productQuotes as $productQuote) {
            if($productQuote['term'] == $applicationLoanTerm){
                
                $termInMonths = $productQuote['term'];
                $monthlyPayment = $productQuote['repayment'];
                $amountFinance = $productQuote['loanAmount'];
                
                $comparison_rate = round(ProxyHelpers::RATE($termInMonths, $monthlyPayment, $amountFinance, 0)*12 *100, 2);
        
                $this->quoteResponse['actual-payment'] = [
                    "base-rate" => $productQuote['financierRate'],
                    "customer-rate" => $productQuote['annualRate'],
                    "term-in-months" => $termInMonths,
                    "monthly-payment" => $monthlyPayment,
                    "commission-inc-gst" => 0,
                    "bank-fees" => 0,
                    "broker-fee" => 0,
                    "naf" => $amountFinance,
                    "balloon" => 0,
                    "account-fee" => 0,
                    "comparison-rate" => $comparison_rate
                ];
            }
        }
        
    }
    
    private function callAPI($payload){
        
        $client = new Client();
        
        $url    = config('lender-services.'.$this->name.'.get-rate.url');
        $partnerId = config('lender-services.'.$this->name.'.partner-id');
        
        $request = [
            'headers' => [
                'Content-Type' => 'application/json',
                'partnerId' => $partnerId
            ],
            'body' => json_encode($payload),
        ];
        
        try
		{
	        $response = $client->request('POST', $url, $request);
            $response = $response->getBody()->getContents();
		}
		catch(\Exception $exception)
		{
            Log::debug("Application ID: ".$this->application->id." | Plenti unable to run: ".$exception->getMessage() ." | Payload : ". json_encode($payload));
            return [
                'code' => 500,
                'message' => 'Plenti unable to run. It might be an internal error.'
            ];
		}
        
        return $response;
    }
    
    private function getValidation($payload){
        $path = CommonHelpers::isWindows() ? self::CONFIG_PATH_WINDOWS . '\validation.php' : self::CONFIG_PATH_LINUX . '/validation.php';
        $fields = include(base_path($path));
        $rules = [];
        
        $validatablePayload = [];
        array_walk_recursive($payload, function($val, $key) use (&$validatablePayload) {
            $validatablePayload[$key] = $val;
        });
        
        foreach ($fields as $fieldName => $field) {
            $rules[$fieldName] = $field['rules'];
        }
        
        return Validator::make($validatablePayload, $rules);
    }
    
    private function getEnumMapping($value, $field){
        $path = CommonHelpers::isWindows() ? self::CONFIG_PATH_WINDOWS . '\enum.php' : self::CONFIG_PATH_LINUX . '/enum.php';
        $enumMapList = include(base_path($path));
        
        $enums = $enumMapList[$field];
        
        foreach ($enums as $key => $enum) {
            if(is_array($enum)){
                if(in_array($value,$enum)){
                    return $key;
                }
            } else if($value == $enum) {
                return $key;
            } 
        }
        
    }
    
    

}