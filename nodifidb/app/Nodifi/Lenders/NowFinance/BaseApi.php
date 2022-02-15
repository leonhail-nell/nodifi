<?php

namespace App\Nodifi\Lenders\NowFinance;

use App\Http\Controllers\EmailController;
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
    private $url;
    private $request;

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

        //* Load all the enums
        $lenderName = ucfirst(Str::camel($this->name));
        $this->enums = LenderHelpers::getEnumValues($lenderName);

        $this->termSlugs = LenderHelpers::getTermSlugsValues($lenderName);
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

    protected function setRequest($endpoint, $payload)
    {
        $url = config('services.'.$this->name.'.url');
        $tokenKey = config('services.'.$this->name.'.token-key');

        $this->request = [
            'headers' => [
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
                'Authorization' => 'Bearer '.$tokenKey,
            ],
            'body' => json_encode($payload),
        ];

        $this->url = $url.'/'.$endpoint;
    }

    protected function post($payload)
    {
        $client = new Client();

        $endpoint = (strpos($this->url, 'getCustomerAccessSeekerEligibility') !== false) ? 'getCustomerAccessSeekerEligibility' : false;

        if (! $endpoint) {
            $endpoint = (strpos($this->url, 'customerApplicationSubmission') !== false) ? 'customerApplicationSubmission' : false;
        }

        // * email sent to chris
        if (config('app.env') == 'dev' && $endpoint != 'getCustomerRate') {
            $nodifiURL = LenderHelpers::getApplicationURL($this->application);

            $emailData = [
                'to' => 'chris.sims@nodifi.com.au',
                'cc' => ['joy.tapar@nodifi.com.au', 'vianca.aquino@nodifi.com.au'],
                'subject' => ucfirst(config('app.env')).' - Now Finance JSON Request - '.$endpoint,
                'body' =>  ['url'=> $nodifiURL, 'body' =>  json_encode($payload)],
                'template' => 'emails/templates/bits/any',
            ];

            $email = new EmailController((object) $emailData);
            $email->sendMail();
        }

        try {
            $response = $client->request('POST', $this->url, $this->request);
            $response = $response->getBody()->getContents();
        } catch (\Exception $exception) {
            if (config('app.env') == 'production' && $endpoint != 'getCustomerRate') {
                $data = [
                    'application' => $this->application,
                    'api-endpoint' => $endpoint,
                    'error-message' => $exception->getMessage(),
                    'request-payload' => json_encode($payload),
                ];

                $lenderName = ucwords(str_replace('-', ' ', $this->name));

                LenderHelpers::sendErrorEmailNotif($data, $lenderName);
            }

            Log::error('Application ID: '.$this->application->id.' | NowFinance unable to run: '.$exception->getMessage().' | Payload : '.json_encode($payload));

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
