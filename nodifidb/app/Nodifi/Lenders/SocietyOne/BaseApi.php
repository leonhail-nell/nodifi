<?php

namespace App\Nodifi\Lenders\SocietyOne;

use App\Nodifi\Lenders\Traits\SocietyOne as SocietyOneTraits;

use App\Http\Helpers\Tests\CommonHelpers; 

use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use GuzzleHttp\Client;


abstract class BaseApi
{
    use SocietyOneTraits;
    protected $name = 'society-one';
    protected $logo = 'lender-logo-society';
    private $application;
    
    protected $quoteResponse = [
        'name' => 'SocietyOne',
        'logo-class' => 'lender-logo-society',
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
    
    const CONFIG_PATH_WINDOWS   = 'resources\files\lookup\lenders\SocietyOne';
    const CONFIG_PATH_LINUX     = 'resources/files/lookup/lenders/SocietyOne';
    
    public function __construct($application)
    {
        $this->application = $application;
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
        
        $termInMonthsResidential = $this->getTermMonthsCurrentResidential($person->occupancies()->get());
        $termInYearsResidential = $this->getTermYearsCurrentResidential($person->occupancies()->get());
        $termInMonthsEmployment = $this->getTimeInEmploymentMonths($person->incomes()->get());
        $termInYearsEmployment = $this->getTimeInEmploymentYears($person->incomes()->get());
        $maritalStatus = ($person->marital_status === "DeFacto") ? "Defacto" : $person->marital_status;
        
        return [
            'loan' => [
                'amount' => $loan->lead_loan_amount,
                'purpose' => $this->getEnumMapping($loan->personal_loan_reason, 'personal_loan_reason'),
                'term' => $this->getEnumMapping($loan->quoted_term_months, 'quoted_term_months'),
                'repaymentFrequency' => 'Monthly',
                'brokerServiceFee' => $loan->requested_broker_fee
            ],
            
            'applicant' => [
                'creditScore' => $person->comprehensive_credit_score,
                'relationshipStatus' => $maritalStatus
            ],
            
            'residential' => [
                'residenceType' => $this->getEnumMapping($occupancy->residential_situation, 'residential_situation'),
                'timeAtAddressMonths' => round($termInMonthsResidential),
                'timeAtAddressYears' => round($termInYearsResidential),
            ],
            
            'employment' => [
                'occupation' => "Manager",
                'currentEmploymentTimeYears' => round($termInYearsEmployment),
                'currentEmploymentTimeMonths' => round($termInMonthsEmployment)
            ]
        ];
    }
    
    protected function callAPI($payload){
        
        $client = new Client();
        
        $url    = config('lender-services.'.$this->name.'.rate-estimate.url');
        $aggregator_id = config('lender-services.'.$this->name.'.aggregator-id');
        $broker_id = config('lender-services.'.$this->name.'.broker-id');
        $api_key = config('lender-services.'.$this->name.'.api-key');
        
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
        
        try
		{
	        $response = $client->request('POST', $url, $request);
            $response = $response->getBody()->getContents();
		}
		catch(\Exception $exception)
		{
            Log::debug("Application ID: ".$this->application->id." | SocietyOne unable to run: ".$exception->getMessage() ." | Payload : ". json_encode($payload));
            return [
                'code' => 500,
                'message' => 'SocietyOne unable to run. It might be an internal error.'
            ];
		}
        
        return $response;
    }
    
    public function getValidation($payload){
        $path = CommonHelpers::isWindows() ? self::CONFIG_PATH_WINDOWS . '\validation.php' : self::CONFIG_PATH_LINUX . '/validation.php';
        $fields = include(base_path($path));
        $rules = [];
        
        $validatable_payload = [];
        array_walk_recursive($payload, function($val, $key) use (&$validatable_payload) {
            $validatable_payload[$key] = $val;
        });
        
        foreach ($fields as $fieldName => $field) {
            $rules[$fieldName] = $field['rules'];
        }
        
        return Validator::make($validatable_payload, $rules);
    }
    
    public function getEnumMapping($value, $field){
        $path = CommonHelpers::isWindows() ? self::CONFIG_PATH_WINDOWS . '\enum.php' : self::CONFIG_PATH_LINUX . '/enum.php';
        $enum_map_list = include(base_path($path));
        
        $enums = $enum_map_list[$field];
        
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