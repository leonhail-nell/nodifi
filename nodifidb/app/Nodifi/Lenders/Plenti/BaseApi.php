<?php

namespace App\Nodifi\Lenders\Plenti;

use App\Http\Helpers\Nodifi\Api\ProxyHelpers;
use App\Nodifi\Lenders\Traits\Plenti as PlentiTraits;

use App\Http\Helpers\Tests\CommonHelpers; 

use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use GuzzleHttp\Client;


abstract class BaseApi
{
    use PlentiTraits;
    protected $name = 'plenti';
    protected $logo = 'lender-logo-plenti';
    public $application;

    protected $contentType = 'application/json';
    
    protected $quoteResponse = [
        'name' => 'Plenti',
        'logo-class' => 'lender-logo-plenti',
        "supporting-docs" => [
            "Please check with lender."
        ],
        "quotable" => 'No',
        "actual-payment" => [],
        "variables" => [
            "ppsr" => 0,
            "monthly-account-fee" => 0,
            "setup-risk-fee" => 0
        ]    
    ];
    
    const CONFIG_PATH_WINDOWS   = 'resources\files\lookup\lenders\Plenti';
    const CONFIG_PATH_LINUX     = 'resources/files/lookup/lenders/Plenti';
    
    public function __construct($application)
    {
        
        $this->application = $application;

        //* Load all the enums
        $this->enums = ProxyHelpers::getEnumValues($this->name);

        //* Plenti URL
        $this->url = config('services.' . $this->name . '.url');


    }
    
    protected function data() {

        return $this->application;
    }
    
    abstract protected function runLender();
    
    public function run() {
        return $this->runLender();
    }
    
    protected function preparePayload(){
        
        $loan = $this->application->loan;
        $person = $this->application->primaryApplicant();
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
                'purpose' =>  $this->getEnumMapping($loan->personal_loan_reason, 'personal_loan_reason'),
                'securedLoan' => false
            ],
            'employment' => [
                'employmentType' =>  $this->getEnumMapping($income->employment_job_status, 'employment_job_status'),
                'years' => round($termInYearsEmployment),
                'months' => round($termInMonthsEmployment),
                'isCurrent' => true
            ],
            'housing'=> [
                'ownershipStatus'=> $this->getEnumMapping($occupancy->residential_situation, 'residential_situation'),
            ],
            'extraFields'=> (object)[],
            'platform'=> 'Retail'
        ];
    }
    
    protected function postAPI($request, $endpoint){
        
        $client = new Client();

        $url    = $this->url . '/' . $endpoint;
  
        try
		{
	        $response = $client->request('POST', $url, $request);
            $response = $response->getBody()->getContents();
		}
		catch(\Exception $exception)
		{
            Log::debug("Application ID: ".$this->application->id." | Plenti unable to run: ".$exception->getMessage() ." | Payload : ". $request['body']);
            return [
                'code' => 400,
                'message' => 'Plenti unable to run. '. $exception->getMessage()
            ];
		}
        
        return $response;
    }

    protected function putAPI($request, $endpoint)
    {
        $client = new Client();

        $url    = $this->url . '/' . $endpoint;

        try {
            $response = $client->request('PUT', $url, $request);
            $response = $response->getBody()->getContents();
        } catch (\Exception $exception) {
            Log::debug("Application ID: " . $this->application->id . " | Plenti unable to run: " . $exception->getMessage() . " | Payload : " . $request['body']);
            return [
                'code' => 400,
                'message' => 'Plenti unable to run. '. $exception->getMessage()
            ];
        }

        return $response;
    }
    
    public function getValidation($payload){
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
    
    public function getEnumMapping($value, $field){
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