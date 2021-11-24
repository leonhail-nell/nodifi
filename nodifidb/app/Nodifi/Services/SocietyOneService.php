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
use Str;

class SocietyOneService extends Service {

    protected $name = 'society-one';
    private $logo = 'lender-logo-society';
    private $application;
    protected $allowedActions = ['update'];
    
    const CONFIG_PATH_WINDOWS   = 'resources\files\lookup\lenders\SocietyOne';
    const CONFIG_PATH_LINUX     = 'resources/files/lookup/lenders/SocietyOne';

    protected function runService() {
        
        $response = $this->getRate();
        
    }
    
    public function runQuote(){
        return $this->getRate();
    }
    
    protected function getRate(){
        
        $data = $this->data();
        $this->application = $data['record'];
        
        $this->quote_response = [
            'name' => ucfirst(Str::camel($this->name)),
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
            
                if(empty($this->quote_response['actual-payment'])){
                    return false;
                } 
            } else {
                $this->quote_response['quotable'] = "No";
                $this->quote_response['status'] = $results;
            }
            
        } else {
            return false;
        }
        
        return $this->quote_response;
        
    }
    
    private function preparePayload(){
        
        $loan = $this->application->loan;
        $person = $this->application->primaryApplicant();
        $occupancy = ProxyHelpers::getCurrentOccupancy($person->occupancies()->get());
        $term_in_months_residential = ProxyHelpers::getTermCurrentResidential($person->occupancies()->get());
        $income = ProxyHelpers::getCurrentIncome($person->incomes()->get());
        $term_in_months_employment = ProxyHelpers::getTimeInEmploymentMonths($person->incomes()->get());
        $marital_status = ($person->marital_status === "DeFacto") ? "Defacto" : $person->marital_status;
        
        return [
            'loan' => [
                'amount' => $loan->lead_loan_amount,
                'purpose' => $this->getEnumMapping($loan->personal_loan_reason, 'personal_loan_reason'),
                'term' => $this->getEnumMapping($loan->quoted_term_months, 'quoted_term_months'),
                'repaymentFrequency' => 'Monthly',
                'brokerServiceFee' => $loan->requested_broker_fee
            ],
            
            'applicant' => [
                'creditScore' => $person->comprehensive_credit_score,
                'relationshipStatus' => $marital_status
            ],
            
            'residential' => [
                'residenceType' => $this->getEnumMapping($occupancy->residential_situation, 'residential_situation'),
                'timeAtAddressMonths' => round($term_in_months_residential),
                'timeAtAddressYears' => round(($term_in_months_residential/12)),
            ],
            
            'employment' => [
                'occupation' => "Manager",
                'currentEmploymentTimeYears' => round(($term_in_months_employment/12)),
                'currentEmploymentTimeMonths' => round($term_in_months_employment)
            ]
        ];
    }
    
    private function formatResponse($response){
        
        $response = json_decode($response,true);
        
        $rateEstimates = $this->getUnsecuredFromResponse($response['rateEstimates']);
        
        if(empty($rateEstimates)){
            return null;
        }
        
        $term_in_months = ($response['rateRequest']['term']*12);
        $monthly_payment = $rateEstimates['repaymentAmount'];
        $amount_finance = $rateEstimates['totalLoanAmount'];
        
        $comparison_rate = round(ProxyHelpers::RATE($term_in_months, $monthly_payment, $amount_finance, 0)*12 *100, 2);
        
        $this->quote_response['actual-payment'] = [
            "base-rate" => 0,
            "customer-rate" => $rateEstimates['interestRate'],
            "term-in-months" => ($response['rateRequest']['term']*12),
            "monthly-payment" => $rateEstimates['repaymentAmount'],
            "commission-inc-gst" => 0,
            "bank-fees" => $rateEstimates['establishmentFee'],
            "broker-fee" => $response['rateRequest']['brokerServiceFee'],
            "naf" => $rateEstimates['totalLoanAmount'],
            "balloon" => 0,
            "account-fee" => 0,
            "comparison-rate" => $comparison_rate
        ];
        
    }
    
    private function getUnsecuredFromResponse($rateEstimates){
        
        foreach($rateEstimates as $rateEstimate){
            if($rateEstimate['loanType'] == "Unsecured"){
                return $rateEstimate;
            }    
        }
        
        return null;
        
    }
    
    private function callAPI($payload){
        
        $client = new Client();
        
        $url    = config('lender-services.'.$this->name.'.rate-estimate.url');
        $aggregator_id = config('lender-services.'.$this->name.'.aggregator-id');
        $broker_id = config('lender-services.'.$this->name.'.broker-id');
        $api_key = config('lender-services.'.$this->name.'.api-key');
        
        $request = [
            'headers' => [
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
                'x-aggregator-id' => $aggregator_id,
                'x-broker-id' => $broker_id,
                'x-api-key' => $api_key,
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
            Log::debug("Application ID: ".$this->application->id." | SocietyOne unable to run: ".$exception->getMessage() ." | Payload : ". json_encode($payload));
            return [
                'code' => 500,
                'message' => 'SocietyOne unable to run. It might be an internal error.'
            ];
		}
        
        return $response;
    }
    
    private function getValidation($payload){
        $path = CommonHelpers::isWindows() ? self::CONFIG_PATH_WINDOWS . '\validation.php' : self::CONFIG_PATH_LINUX . '/validation.php';
        $fields = include(base_path($path));
        $rules = [];
        
        $validatable_payload = [];
        array_walk_recursive($payload, function($val, $key) use (&$validatable_payload) {
            $validatable_payload[$key] = $val;
        });
        
        foreach ($fields as $fieldName => $field) {
            $rules[$fieldName] = $field['rules'];
        }
        
        return Validator::make($validatable_payload, $rules);
    }
    
    private function getEnumMapping($value, $field){
        $path = CommonHelpers::isWindows() ? self::CONFIG_PATH_WINDOWS . '\enum.php' : self::CONFIG_PATH_LINUX . '/enum.php';
        $enum_map_list = include(base_path($path));
        
        $enums = $enum_map_list[$field];
        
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