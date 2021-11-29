<?php

namespace App\Nodifi\Lenders\Plenti\Quote;

use App\Nodifi\Lenders\Plenti\BaseApi;

use Illuminate\Support\Facades\Log;

class Personal extends BaseApi
{
    protected function runLender()
    {
        $application = $this->data();
        
        $payload = $this->preparePayload();
        
        $validate = $this->getValidation($payload);

        $partnerId = config('services.' . $this->name . '.partner-personal-id');

        $request = [
            'headers' => [
                'Content-Type' => $this->contentType,
                'partnerId' => $partnerId
            ],
            'body' => json_encode($payload),
        ];
        
        if (!$validate->fails()) {
            $results = $this->postAPI($request, config('services.' . $this->name . '.get-rate.url'));
            
            if(!isset($results['code'])){
                $this->formatResponse($results);
            
                if(empty($this->quoteResponse['actual-payment'])){
                    Log::debug("Application ID: ".$application->id." | Plenti is not quotable. | Payload : ". json_encode($payload));
                    return false;
                } 
            } else {
                $this->quoteResponse['status'] = $results;
            }
            
        } else {
            Log::debug("Application ID: ".$application->id." | Plenti unable to run: ".$validate->errors()->first()." | Payload : ". json_encode($payload));
            return false;
        }
        
        return $this->quoteResponse;
    }
    
    protected function preparePayload(){
        
        $application = $this->data();
        $loan = $application->loan;
        $person = $application->primaryApplicant();
        $occupancy = $this->getCurrentOccupancy($person->occupancies()->get());
        $income = $this->getCurrentIncome($person->incomes()->get());
        $termInMonthsEmployment = $this->getTimeInEmploymentMonths($person->incomes()->get());
        $termInYearsEmployment = $this->getTimeInEmploymentYears($person->incomes()->get());
        
        return [
            'experience' => 'Standard',
            'applicant' => [
                'creditScore' => $person->comprehensive_credit_score
            ],
            'loan' => [
                'amount' => $loan->lead_loan_amount,
                'purpose' => $this->enums['purpose'][$loan->personal_loan_reason],
                'securedLoan' => false
            ],
            'employment' => [
                'employmentType' => $this->enums['employment_type'][$income->employment_job_status],
                'years' => round($termInYearsEmployment),
                'months' => round($termInMonthsEmployment),
                'isCurrent' => true
            ],
            'housing'=> [
                'ownershipStatus'=> $this->enums['ownership_status'][$occupancy->residential_situation]
            ],
            'extraFields'=> (object)[],
            'platform'=> 'Retail'
        ];
    }
    
    private function formatResponse($response){
        
        $application = $this->data();
        $response = json_decode($response,true);
        
        if(empty($response)){
            return null;
        }
        
        $applicationLoanTerm = $application->loan->quoted_term_months;
        $productQuotes = $response['productQuotes'];
        
        foreach ($productQuotes as $productQuote) {
            if($productQuote['term'] == $applicationLoanTerm){
                
                $termInMonths = $productQuote['term'];
                $monthlyPayment = $productQuote['repayment'];
                $amountFinance = $productQuote['loanAmount'];
                
                $comparison_rate = $this->getComparisonRate($termInMonths, $monthlyPayment, $amountFinance, 0);
                
                $this->quoteResponse['quotable'] = "Yes";
        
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
}