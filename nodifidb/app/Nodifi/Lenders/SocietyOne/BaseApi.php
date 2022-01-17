<?php

namespace App\Nodifi\Lenders\SocietyOne;

use App\Http\Controllers\EmailController;
use App\Http\Helpers\LenderHelpers;
use App\Http\Helpers\Tests\CommonHelpers;
use App\Nodifi\Lenders\Traits\SocietyOne as SocietyOneTraits;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Str;

abstract class BaseApi
{
    use SocietyOneTraits;
    protected $name = 'society-one';
    protected $logo = 'lender-logo-society';
    protected $application;

    protected $quoteResponse = [
        'name' => 'SocietyOne',
        'logo-class' => 'lender-logo-society',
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

    const CONFIG_PATH_WINDOWS = 'resources\files\lookup\lenders\SocietyOne';
    const CONFIG_PATH_LINUX = 'resources/files/lookup/lenders/SocietyOne';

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

    protected function preparePayload()
    {
        $loan = $this->application->loan;
        $person = $this->application->primaryApplicant();
        $occupancy = $this->getCurrentOccupancy($person->occupancies()->get());
        $income = $this->getCurrentIncome($person->incomes()->get());

        $termInMonthsResidential = $this->getTermMonthsCurrentResidential($person->occupancies()->get());
        $termInYearsResidential = $this->getTermYearsCurrentResidential($person->occupancies()->get());
        $termInMonthsEmployment = $this->getTimeInEmploymentMonths($person->incomes()->get());
        $termInYearsEmployment = $this->getTimeInEmploymentYears($person->incomes()->get());
        $maritalStatus = ($person->marital_status === 'DeFacto') ? 'Defacto' : $person->marital_status;
        $brokerServiceFee = $this->getOriginationFee($loan->requested_broker_fee);

        return [
            'loan' => [
                'amount' => $loan->lead_loan_amount,
                'purpose' => $this->enums['purpose'][$loan->personal_loan_reason],
                'term' => $this->enums['term'][$loan->quoted_term_months] ?? null,
                'repaymentFrequency' => 'Monthly',
                'brokerServiceFee' => $brokerServiceFee,
            ],

            'applicant' => [
                'creditScore' => $person->comprehensive_credit_score,
                'relationshipStatus' => $maritalStatus,
            ],

            'residential' => [
                'residenceType' => $this->enums['residence_type'][$occupancy->residential_situation],
                'timeAtAddressMonths' => round($termInMonthsResidential),
                'timeAtAddressYears' => round($termInYearsResidential),
            ],

            'employment' => [
                'occupation' => 'Manager',
                'currentEmploymentTimeYears' => round($termInYearsEmployment),
                'currentEmploymentTimeMonths' => round($termInMonthsEmployment),
            ],
        ];
    }

    protected function setRequest($payload)
    {
        return [
            'headers' => [
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
                'x-aggregator-id' => config('services.'.$this->name.'.aggregator-id'),
                'x-broker-id' => config('services.'.$this->name.'.broker-id'),
                'x-api-key' => config('services.'.$this->name.'.api-key'),
            ],
            'body' => json_encode($payload),
        ];

    }

    protected function post($payload, $endpoint)
    {
        $client = new Client();
        $url = $this->url.'/'.$endpoint;

        $request = $this->setRequest($payload);

        try {
            $response = $client->request('POST', $url, $request);
            $response = $response->getBody()->getContents();
        } catch (\Exception $exception) {
            
            Log::error('Application ID: '.$this->application->id.' | '. $this->name . ' unable to run POST method: '.$exception->getMessage().' | Payload : '.$request['body']);

            return [
                'code' => 400,
                'message' => $this->name . ' unable to run. '.$exception->getMessage(),
            ];
        }

        return $response;
    }

    protected function callAPI($payload)
    {
        $client = new Client();

        // $url = config('services.'.$this->name.'.rate-estimate.url');
        $url = $this->url.'/'.'get-rate-estimate';
        $aggregator_id = config('services.'.$this->name.'.aggregator-id');
        $broker_id = config('services.'.$this->name.'.broker-id');
        $api_key = config('services.'.$this->name.'.api-key');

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

        try {
            $response = $client->request('POST', $url, $request);
            $response = $response->getBody()->getContents();

            Log::info('API response ', [$response] );

        } catch (\Exception $exception) {
            Log::error('Application ID: '.$this->application->id.' | SocietyOne unable to run: '.$exception->getMessage().' | Payload : '.json_encode($payload));

            return [
                'code' => 500,
                'message' => 'SocietyOne unable to run. It might be an internal error.',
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
