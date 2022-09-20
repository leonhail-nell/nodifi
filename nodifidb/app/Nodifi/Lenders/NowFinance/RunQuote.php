<?php

namespace App\Nodifi\Lenders\NowFinance;

// use App\Nodifi\Lenders\NowFinance\BaseApi;
use App\Http\Helpers\CommonHelpers;
use App\Nodifi\Lenders\BaseApi;
use App\Nodifi\Lenders\Credentials\Credentials;
use App\Nodifi\Lenders\Traits\NowFinance as NowFinanceTraits;
use Illuminate\Support\Facades\Log;

class RunQuote extends BaseApi
{
    use NowFinanceTraits;
    private $endpoint = 'getCustomerRate';

    const CONFIG_PATH_WINDOWS = 'resources\files\lookup\lenders\NowFinance';
    const CONFIG_PATH_LINUX = 'resources/files/lookup/lenders/NowFinance';

    protected function runLender()
    {
        $application = $this->data();

        $this->setDefaultQuoteResponse();
        $this->setPayload();

        $validationPath = CommonHelpers::isWindows() ? self::CONFIG_PATH_WINDOWS.'\validation.php' : self::CONFIG_PATH_LINUX.'/validation.php';
        $validate = $this->validate($this->payload, $validationPath);

        if (! $validate->fails()) {
            $this->setRequest();
            $results = $this->post($this->request, $this->endpoint);

            if (! isset($results['code'])) {
                $this->formatResponse($results, $application);

                if (empty($this->quoteResponse['actual-payment'])) {
                    Log::debug('Application ID: '.$application->id.' | NowFinance is not quotable. | Payload : '.json_encode($this->payload));

                    return false;
                }
            } else {
                $this->quoteResponse['status'] = $results;
            }
        } else {
            Log::debug('Application ID: '.$application->id.' | NowFinance unable to run: '.$validate->errors()->first().' | Payload : '.json_encode($this->payload));

            return false;
        }

        return $this->quoteResponse;
    }

    protected function setPayload()
    {
        $application = $this->data();
        $loan = $application->loan;
        $person = $application->primaryApplicant();

        $orginationFeeCriteria = $this->getOriginationFeeCriteria($loan->requested_required_loan_amount);
        $requestedBrokerFee = $loan->requested_broker_fee ?? 0;
        $originationFee = min($requestedBrokerFee, $orginationFeeCriteria);

        $this->payload = [
            'score' => $person->comprehensive_credit_score,
            'loan_amount' => $loan->requested_required_loan_amount,
            'term_in_months' => $loan->requested_term_months,
            'billing_frequency' => $this->enums['billing_frequency'][$loan->requested_payment_frequency],
            'origination_fee' => $originationFee,
        ];
    }

    protected function setRequest()
    {
        /** @var \App\Nodifi\Lenders\Credentials\NowFinance\Personal $credentials */
        $credentials = Credentials::forApplication($this->application);

        $this->request = [
            'headers' => [
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
                'Authorization' => "Bearer {$credentials->tokenKey}",
            ],
            'body' => json_encode($this->payload),
        ];
    }

    private function formatResponse($response, $application)
    {
        $response = json_decode($response, true);

        if (empty($response)) {
            return;
        }

        $termInMonths = $response['data']['loan_term'];
        $monthlyPayment = $this->getMonthlyPayment($response['data']['repayment_frequency'], $response['data']['repayment_amount']);
        $amountFinance = $response['data']['total_amount_inc_fees'];
        $originationFee = (isset($response['data']['origination_fee'])) ? $response['data']['origination_fee'] : $response['origination_fee'];

        $this->quoteResponse = array_merge($this->quoteResponse, [
            'quotable' => 'Yes',
            'actual-payment' => [
                'base-rate' => 0,
                'customer-rate' => $response['data']['interest_rate'],
                'term-in-months' => $termInMonths,
                'monthly-payment' => $monthlyPayment,
                'commission-inc-gst' => 0,
                'bank-fees' => 0,
                'broker-fee' => $originationFee,
                'naf' => $amountFinance,
                'balloon' => 0,
                'account-fee' => 0,
                'comparison-rate' => $response['data']['comparison_rate'],
            ],
            'variables' => [
                'monthly-account-fee' => $response['data']['debit_fee'],
                'setup-risk-fee' => $response['data']['application_fee'],
            ],
        ]);
    }

    private function getUnsecuredFromResponse($rateEstimates)
    {
        foreach ($rateEstimates as $rateEstimate) {
            if ($rateEstimate['loanType'] == 'Unsecured') {
                return $rateEstimate;
            }
        }
    }
}
