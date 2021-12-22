<?php
namespace App\Nodifi\Lenders\NowFinance\Quote;

use App\Nodifi\Lenders\NowFinance\BaseApi;

use Illuminate\Support\Facades\Log;

class Personal extends BaseApi
{
    protected function runLender()
    {
        $application = $this->data();
        
        $payload = $this->preparePayload($application);
        $validate = $this->getValidation($payload);
        
        if (!$validate->fails()) {
            
            $endpoint  = config('services.'.$this->name.'.get-customer-rate.url');
            $this->setRequest($endpoint,$payload);
            $results = $this->post($payload);
            
            if(!isset($results['code'])){
                $this->formatResponse($results, $application);
            
                if(empty($this->quoteResponse['actual-payment'])){
                    Log::debug("Application ID: ".$application->id." | NowFinance is not quotable. | Payload : ". json_encode($payload));
                    return false;
                } 
            } else {
                $this->quoteResponse['status'] = $results;
            }
            
        } else {
            Log::debug("Application ID: ".$application->id." | NowFinance unable to run: ".$validate->errors()->first()." | Payload : ". json_encode($payload));
            return false;
        }
        
        return $this->quoteResponse;
    }
    
    private function preparePayload($application){
        
        $loan = $application->loan;
        $person = $application->primaryApplicant();
        
        $orginationFeeCriteria = $this->getOriginationFeeCriteria($loan->lead_loan_amount);
        $originationFee = min($loan->requested_broker_fee,$orginationFeeCriteria);
        $loanAmount = $loan->lead_loan_amount + $loan->requested_broker_fee;
        
        return [
            'score' => $person->comprehensive_credit_score,
            'loan_amount' => $loanAmount,
            'term_in_months' => $loan->quoted_term_months,
            'billing_frequency' => 'weekly',
            'origination_fee' => $originationFee
        ];
    }
    
    private function formatResponse($response, $application){
        
        $response = json_decode($response,true);
        
        if(empty($response)){
            return null;
        }
        
        $termInMonths = $response['data']['loan_term'];
        $monthlyPayment = $response['data']['repayment_amount'];
        $amountFinance = $response['data']['total_amount_inc_fees'];
        $originationFee = (isset($response['data']['origination_fee'])) ? $response['data']['origination_fee'] : $response['origination_fee'];
        
        $this->quoteResponse['quotable'] = "Yes";
        
        $this->quoteResponse['actual-payment'] = [
            "base-rate" => 0,
            "customer-rate" => $response['data']['interest_rate'],
            "term-in-months" => $termInMonths,
            "monthly-payment" => $monthlyPayment,
            "commission-inc-gst" => 0,
            "bank-fees" => 0,
            "broker-fee" => (isset($response['data']['origination_fee'])) ? $response['data']['origination_fee'] : $response['origination_fee'],
            "naf" => $amountFinance,
            "balloon" => 0,
            "account-fee" => 0,
            "comparison-rate" => $response['data']['comparison_rate']
        ];
        
        $this->quoteResponse['variables']['monthly-account-fee'] = $response['data']['debit_fee'];
        $this->quoteResponse['variables']['setup-risk-fee'] = $response['data']['application_fee'];
        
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