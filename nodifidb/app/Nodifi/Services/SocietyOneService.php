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

class SocietyOneService extends Service {

    protected $name = 'society-one';
    private $application;
    protected $allowedActions = ['update'];
    
    const CONFIG_PATH_WINDOWS   = 'resources\files\lookup\SocietyOne';
    const CONFIG_PATH_LINUX     = 'resources/files/lookup/SocietyOne';

    protected function runService() {
        
        $response = $this->getRateEstimate();

        // $this->responseData   = $response['data'];
        // $this->responseStatus = $response['status'];
        
    }
    
    protected function getRateEstimate(){
        
        $data = $this->data();
        
        if ($this->isQueryService()) {
            $this->application = $data['record'];
        }
        else {
			abort(404, "SocietyOne route service not supported.");
        }
        
        $quoteResult = json_decode($this->application->quote()->first()->results,true);
        
        $payload = $this->preparePayload();
        $validate = $this->getValidation($payload);
        
        if (!$validate->fails()) {
            $results = $this->callAPI($payload);
            $response = $this->formatResponse($results);
            
            if(!empty($response)){
                $quoteResult['lenders'] = array_merge($quoteResult['lenders'],$response);
            } else {
                if(isset($quoteResult['lenders'][$this->name])){
                    unset($quoteResult['lenders'][$this->name]);
                }
            }
        } else {
            if(isset($quoteResult['lenders'][$this->name])){
                unset($quoteResult['lenders'][$this->name]);
            }
        }
        
        $this->application->quote()->updateOrCreate(
            [
                'quoteable_type' => 'applications',
                'quoteable_id' => $this->application->id,
            ],
            [ 'results' => json_encode($quoteResult) ]
        );
        
    }
    
    private function preparePayload(){
        
        $loan = $this->application->loan;
        $person = $this->application->primaryApplicant();
        $occupancy = ProxyHelpers::getCurrentOccupancy($person->occupancies()->get());
        $term_in_months_residential = ProxyHelpers::getTermCurrentResidential($person->occupancies()->get());
        $income = ProxyHelpers::getCurrentIncome($person->incomes()->get());
        $term_in_months_employment = ProxyHelpers::getTimeInEmploymentMonths($person->incomes()->get());
        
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
                'relationshipStatus' => $person->marital_status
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
        
        
        return [
            $this->name => [
                'name' => 'SocietyOne',
                'logo-class' => 'lender-logo-wisr',
                "supporting-docs" => [
                    "Please check with lender."
                ],
                "quoteable" => 'Yes',
                "actual-payment" => [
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
                ]
            ]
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
        
        $url    = config($this->name.'.rate-estimate.url');
        $aggregator_id = config($this->name.'.aggregator-id');
        $broker_id = config($this->name.'.broker-id');
        $api_key = config($this->name.'.api-key');
        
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
        
        $response = $client->request('POST', $url, $request);
        $response = $response->getBody()->getContents();
        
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