<?php

namespace App\Nodifi\Lenders\NowFinance;

use App\Http\Helpers\LenderHelpers;
use App\Http\Helpers\Tests\CommonHelpers;
use App\Nodifi\Lenders\Traits\NowFinance as NowFinanceTraits;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Str;

abstract class BaseApi
{
    use NowFinanceTraits;
    protected $name = 'now-finance';
    protected $logo = 'lender-logo-nowfinance';
    private $application;

    protected $quoteResponse = [
        'name' => 'NowFinance',
        'logo-class' => 'lender-logo-nowfinance',
        'supporting-docs' => [
            'Please check with lender.',
        ],
        'quotable' => 'No',
        'actual-payment' => [],
        'variables' => [
            'ppsr' => 0,
            'monthly-account-fee' => 0,
            'setup-risk-fee' => 0,
        ],
    ];

    const CONFIG_PATH_WINDOWS = 'resources\files\lookup\lenders\NowFinance';
    const CONFIG_PATH_LINUX = 'resources/files/lookup/lenders/NowFinance';

    public function __construct($application)
    {
        $this->application = $application;

        $lenderName = ucfirst(Str::camel($this->name));
        $this->enums = LenderHelpers::getEnumValues($lenderName);
    }

    protected function data()
    {
        return $this->application;
    }

    abstract protected function runLender();

    public function run()
    {
        return $this->runLender();
    }

    protected function preparePayload()
    {
        $loan = $this->application->loan;
        $person = $this->application->primaryApplicant();

        $orginationFeeCriteria = $this->getOriginationFeeCriteria($loan->lead_loan_amount);
        $originationFee = min($loan->requested_broker_fee, $orginationFeeCriteria);
        $loanAmount = $loan->lead_loan_amount + $loan->requested_broker_fee;

        return [
            'score' => $person->comprehensive_credit_score,
            'loan_amount' => $loanAmount,
            'term_in_months' => $loan->quoted_term_months,
            'billing_frequency' => $this->enums['billing_frequency'][$loan->requested_payment_frequency],
            'origination_fee' => $originationFee,
        ];
    }

    protected function post($payload, $endpoint)
    {
        $client = new Client();

        $url = config('services.'.$this->name.'.url').'/'.$endpoint;
        $tokenKey = config('services.'.$this->name.'.token-key');

        $request = [
            'headers' => [
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
                'Authorization' => 'Bearer '.$tokenKey,
            ],
            'body' => json_encode($payload),
        ];

        try {
            $response = $client->request('POST', $url, $request);
            $response = $response->getBody()->getContents();
        } catch (\Exception $exception) {
            
            if (config('app.env') == 'production') {
                $data = [
                    'application' => $this->application,
                    'api-endpoint' => $url,
                    'error-message' => $exception->getMessage(),
                    'request-payload' => json_encode($payload),
                ];

                $lenderName = ucwords(str_replace('-', ' ', $this->name));

                LenderHelpers::sendErrorEmailNotif($data, $lenderName);
            }

            // Log::error('Application ID: '.$this->application->id.' | NowFinance unable to run: '.$exception->getMessage().' | Payload : '.json_encode($payload));
            
            return [
                'code' => 500,
                'message' => 'NowFinance unable to run. It might be an internal error.',
            ];
        }

        return $response;
    }

    public function getValidation($payload)
    {
        $path = CommonHelpers::isWindows() ? self::CONFIG_PATH_WINDOWS.'\validation.php' : self::CONFIG_PATH_LINUX.'/validation.php';
        $fields = include base_path($path);
        $rules = [];

        $validatable_payload = [];
        array_walk_recursive($payload, function ($val, $key) use (&$validatable_payload) {
            $validatable_payload[$key] = $val;
        });

        foreach ($fields as $fieldName => $field) {
            $rules[$fieldName] = $field['rules'];
        }

        return Validator::make($validatable_payload, $rules);
    }
}
