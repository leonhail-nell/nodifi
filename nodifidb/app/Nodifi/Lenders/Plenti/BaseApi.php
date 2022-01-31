<?php

namespace App\Nodifi\Lenders\Plenti;

use App\Http\Controllers\EmailController;
use App\Http\Helpers\LenderHelpers;
use App\Http\Helpers\Tests\CommonHelpers;
use App\Nodifi\Lenders\Traits\Plenti as PlentiTraits;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Str;

abstract class BaseApi
{
    use PlentiTraits;
    protected $name = 'plenti';
    protected $logo = 'lender-logo-plenti';
    public $application;

    protected $headers = ['Content-Type' => 'application/json'];

    protected $quoteResponse = [
        'name' => 'Plenti',
        'logo-class' => 'lender-logo-plenti',
        'supporting-docs' => [
            'Please check with lender.',
        ],
        'quotable' => 'No',
        'actual-payment' => [],
        'variables' => [],
    ];

    const CONFIG_PATH_WINDOWS = 'resources\files\lookup\lenders\Plenti';
    const CONFIG_PATH_LINUX = 'resources/files/lookup/lenders/Plenti';

    public function __construct($application)
    {
        $this->application = $application;

        //* Load all the enums
        $lenderName = ucfirst(Str::camel($this->name));
        $this->enums = LenderHelpers::getEnumValues($lenderName);

        //* Plenti URL
        $this->url = config('services.'.$this->name.'.url');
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

    protected function setRequest($loanType, $payload = null)
    {
        $partnerId = config('services.'.$this->name.'.partner-'.$loanType.'-id');
        $this->headers['partnerId'] = $partnerId;

        if (empty($payload)) {
            return  ['headers' => $this->headers];
        } else {
            return  [
                'headers' => $this->headers,
                'body' => json_encode($payload),
            ];
        }
    }

    protected function formatQuoteResponse($response)
    {
        $response = json_decode($response, true);

        if (empty($response)) {
            return;
        }

        $loanTerm = $this->application->loan->quoted_term_months;
        $productQuotes = $response['productQuotes'];

        foreach ($productQuotes as $productQuote) {
            if ($productQuote['term'] == $loanTerm) {
                $termInMonths = $productQuote['term'];
                $monthlyPayment = $productQuote['repayment'];
                $amountFinance = $productQuote['loanAmount'];

                $comparison_rate = $this->getComparisonRate($termInMonths, $monthlyPayment, $amountFinance, 0);
                
                list($bankFees,$monthlyAccountFee,$commissionIncGst, $riskFee, $originationFee) = $this->getUpfrontRepaymentFees($productQuote, $amountFinance);

                $this->quoteResponse['quotable'] = 'Yes';

                $this->quoteResponse['actual-payment'] = [
                    'base-rate' => $productQuote['financierRate'],
                    'customer-rate' => $productQuote['annualRate'],
                    'term-in-months' => $termInMonths,
                    'monthly-payment' => $monthlyPayment,
                    'commission-inc-gst' => $commissionIncGst,
                    'bank-fees' => $bankFees,
                    'broker-fee' => $originationFee,
                    'naf' => $amountFinance,
                    'balloon' => 0,
                    'account-fee' => $monthlyAccountFee,
                    'comparison-rate' => $comparison_rate,
                ];
                
                $this->quoteResponse['variables'] = [
                    'ppsr' => 0,
                    'monthly-account-fee' => $monthlyAccountFee,
                    'setup-risk-fee' => $riskFee,
                ];
            }
        }
    }

    protected function post($request, $endpoint)
    {
        $client = new Client();
        $url = $this->url.'/'.$endpoint;

        // * email sent to chris
        if (config('app.env') == 'dev' && strpos($endpoint, 'lenderApplication') !== false) {
            $nodifiURL = LenderHelpers::getApplicationURL($this->application);

            $emailData = [
                'to' => 'chris.sims@nodifi.com.au',
                'cc' => ['joy.tapar@nodifi.com.au', 'vianca.aquino@nodifi.com.au'],
                'subject' => ucfirst(config('app.env')).' - Plenti JSON Request',
                'body' =>  ['url'=> $nodifiURL, 'body' =>  $request['body']],
                'template' => 'emails/templates/bits/any',
            ];

            $email = new EmailController((object) $emailData);
            $email->sendMail();
        } 

        try {
            $response = $client->request('POST', $url, $request);
            $response = $response->getBody()->getContents();
        } catch (\Exception $exception) {
            
            if (config('app.env') == 'production' && strpos($endpoint, 'lenderApplication') !== false) {
                $data = [
                    'application' => $this->application,
                    'api-endpoint' => $endpoint,
                    'error-message' => $exception->getMessage(),
                    'request-payload' => $request['body'],
                ];
    
                $lenderName = ucwords(str_replace('-', ' ', $this->name));
    
                LenderHelpers::sendErrorEmailNotif($data, $lenderName);
            } 
            
            Log::error('Application ID: '.$this->application->id.' | Plenti unable to run POST method: '.$exception->getMessage().' | Payload : '.$request['body']);
            

            return [
                'code' => 500,
                'message' => 'Plenti unable to run. '.$exception->getMessage(),
            ];
        }

        return $response;
    }

    protected function get($request, $endpoint)
    {
        $client = new Client();
        $url = $this->url.'/'.$endpoint;

        try {
            $response = $client->request('GET', $url, $request);
            $response = $response->getBody()->getContents();
        } catch (\Exception $exception) {
            Log::error('Application ID: '.$this->application->id.' | Plenti unable to run GET method: '.$exception->getMessage());

            return [
                'code' => 400,
                'message' => 'Plenti unable to run. '.$exception->getMessage(),
            ];
        }

        return $response;
    }

    protected function put($request, $endpoint)
    {
        $client = new Client();

        $url = $this->url.'/'.$endpoint;

        try {
            $response = $client->request('PUT', $url, $request);
            $response = $response->getBody()->getContents();
        } catch (\Exception $exception) {
            Log::error('Application ID: '.$this->application->id.' | Plenti unable to run: '.$exception->getMessage().' | Payload : '.$request['body']);

            return [
                'code' => 400,
                'message' => 'Plenti unable to run. '.$exception->getMessage(),
            ];
        }

        return $response;
    }

    public function getValidation($payload)
    {
        $path = CommonHelpers::isWindows() ? self::CONFIG_PATH_WINDOWS.'\validation.php' : self::CONFIG_PATH_LINUX.'/validation.php';
        $fields = include base_path($path);
        $rules = [];

        $validatablePayload = [];
        array_walk_recursive($payload, function ($val, $key) use (&$validatablePayload) {
            $validatablePayload[$key] = $val;
        });

        foreach ($fields as $fieldName => $field) {
            $rules[$fieldName] = $field['rules'];
        }

        return Validator::make($validatablePayload, $rules);
    }
}
