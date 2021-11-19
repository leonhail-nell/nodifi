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

        $this->responseData   = $response['data'];
        $this->responseStatus = $response['status'];
        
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
            "quoteable" => 'Yes',
            "actual-payment" => [],
            "variables" => [
                "ppsr" => 0,
                "monthly-account-fee" => 0,
                "setup-risk-fee" => 0
            ]
        ];
        
        $payload = $this->preparePayload();
        // $validate = $this->getValidation($payload);
        
        // if (!$validate->fails()) {
            $results = $this->callAPI($payload);
            
            dd($results);
            
            // if(!isset($results['code'])){
            //     $this->formatResponse($results);
            
            //     if(empty($this->quoteResponse['actual-payment'])){
            //         return false;
            //     } 
            // } else {
            //     $this->quoteResponse['quoteable'] = "No";
            //     $this->quoteResponse['status'] = $results;
            // }
            
        // } else {
        //     return false;
        // }
        
        return $this->quoteResponse;
        
    }
    
    private function preparePayload(){
        
        $loan = $this->application->loan;
        $person = $this->application->primaryApplicant();
        // $occupancy = ProxyHelpers::getCurrentOccupancy($person->occupancies()->get());
        // $termInMonthsResidential = ProxyHelpers::getTermCurrentResidential($person->occupancies()->get());
        // $income = ProxyHelpers::getCurrentIncome($person->incomes()->get());
        // $termInMonthsEmployment = ProxyHelpers::getTimeInEmploymentMonths($person->incomes()->get());
        
        return [
            'experience' => 'Standard',
            'applicant' => [
                'creditScore' => 700
            ],
            'loan' => [
                'amount' => 40000,
                'purpose' => 'HomeImprovement',
                'securedLoan' => false
            ],
            'employment' => [
                'employmentType' => 'FullTime',
                'years' => 10,
                'months' => 2,
                'isCurrent' => true
            ],
            'housing'=> [
                'ownershipStatus'=> 'OwnAHomeWithMortgage'
            ],
            'extraFields'=> [],
            'platform'=> 'Retail'
        ];
    }
    
    private function formatResponse($response){
        
        $response = json_decode($response,true);
        
        $rateEstimates = [];
        
        if(empty($rateEstimates)){
            return null;
        }
        
        // $termInMonths = ($response['rateRequest']['term']*12);
        // $monthlyPayment = $rateEstimates['repaymentAmount'];
        // $amountFinance = $rateEstimates['totalLoanAmount'];
        
        // $comparison_rate = round(ProxyHelpers::RATE($termInMonths, $monthlyPayment, $amountFinance, 0)*12 *100, 2);
        
        // $this->quoteResponse['actual-payment'] = [
        //     "base-rate" => 0,
        //     "customer-rate" => $rateEstimates['interestRate'],
        //     "term-in-months" => ($response['rateRequest']['term']*12),
        //     "monthly-payment" => $rateEstimates['repaymentAmount'],
        //     "commission-inc-gst" => 0,
        //     "bank-fees" => $rateEstimates['establishmentFee'],
        //     "broker-fee" => $response['rateRequest']['brokerServiceFee'],
        //     "naf" => $rateEstimates['totalLoanAmount'],
        //     "balloon" => 0,
        //     "account-fee" => 0,
        //     "comparison-rate" => $comparison_rate
        // ];
        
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
        
        // try
		// {
	        $response = $client->request('POST', $url, $request);
            $response = $response->getBody()->getContents();
		// }
		// catch(\Exception $exception)
		// {
        //     Log::debug("Application ID: ".$this->application->id." | Plenti unable to run: ".$exception->getMessage());
        //     return [
        //         'code' => 500,
        //         'message' => 'Plenti unable to run. It might be an internal error.'
        //     ];
		// }
        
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