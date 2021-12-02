<?php
namespace App\Nodifi\Lenders\SocietyOne\Quote;

use App\Nodifi\Lenders\SocietyOne\BaseApi;

use Illuminate\Support\Facades\Log;

class Personal extends BaseApi
{
    protected function runLender()
    {
        $application = $this->data();
        
        $payload = $this->preparePayload();
        $validate = $this->getValidation($payload);
        
        if (!$validate->fails()) {
            $results = $this->callAPI($payload);
            
            if(!isset($results['code'])){
                $this->formatResponse($results, $application);
            
                if(empty($this->quoteResponse['actual-payment'])){
                    Log::debug("Application ID: ".$application->id." | SocietyOne is not quotable. | Payload : ". json_encode($payload));
                    return false;
                } 
            } else {
                $this->quoteResponse['status'] = $results;
            }
            
        } else {
            Log::debug("Application ID: ".$application->id." | SocietyOne unable to run: ".$validate->errors()->first()." | Payload : ". json_encode($payload));
            return false;
        }
        
        return $this->quoteResponse;
    }
    
    private function formatResponse($response, $application){
        
        $response = json_decode($response,true);
        
        $rateEstimates = $this->getUnsecuredFromResponse($response['rateEstimates']);
        
        if(empty($rateEstimates)){
            return null;
        }
        
        $termInMonths = ($response['rateRequest']['term']*12);
        $monthlyPayment = $rateEstimates['repaymentAmount'];
        $amountFinance = $rateEstimates['totalLoanAmount'];
        
        $comparisonRate = $this->getComparisonRate($termInMonths, $monthlyPayment, $amountFinance, 0);
        
        $this->quoteResponse['quotable'] = "Yes";
        
        $this->quoteResponse['actual-payment'] = [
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
            "comparison-rate" => $comparisonRate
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
}