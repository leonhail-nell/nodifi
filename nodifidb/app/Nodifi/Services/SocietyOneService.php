<?php

namespace App\Nodifi\Services;

use App\Http\Helpers\JsonApi\Resources;
use App\Nodifi\Service;
use App\Http\Helpers\Nodifi\Api\ProxyHelpers;
use App\Http\Helpers\Tests\CommonHelpers;
use GuzzleHttp\Client;
use App\Events\Services\TriggeredService;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class SocietyOneService extends Service {

    protected $name = 'society-one';
    private $application;
    protected $allowedActions = ['update'];
    
    const CONFIG_PATH_WINDOWS   = 'resources\files\lookup\SocietyOne';
    const CONFIG_PATH_LINUX     = 'resources/files/lookup/SocietyOne';

    protected function runService() {
        
        $response = $this->getRateEstimate();

        $this->responseData   = $response['data'];
        $this->responseStatus = $response['status'];
        
    }
    
    protected function getRateEstimate(){
        
        $data = $this->data();
        
        if ($this->isQueryService()) {
            $this->application = $data['record'];
        }
        else {
			abort(404, "SocietyOne route service not supported.");
        }
        
        $payload = $this->preparePayload();
        
        $results = $this->callAPI($payload);
        
        dd($results);
        
        // $this->application->quote()->updateOrCreate(
        //     [
        //         'quoteable_type' => 'applications',
        //         'quoteable_id' => $this->application->id,
        //     ],
        //     [ 'results' => $results ]
        // );
        
        event(new TriggeredService('run.society-one'));
        
    }
    
    private function preparePayload(){
        
        $loan = $this->application->loan;
        $person = $this->application->primaryApplicant();
        $occupancy = ProxyHelpers::getCurrentOccupancy($person->occupancies()->get());
        $term_in_months_residential = ProxyHelpers::getTermCurrentResidential($person->occupancies()->get());
        $income = ProxyHelpers::getCurrentIncome($person->incomes()->get());
        $term_in_months_employment = ProxyHelpers::getTimeInEmploymentMonths($person->incomes()->get());
        
        
        $this->getEnumMapping();
        
        return [
            'loan' => [
                'amount' => $loan->lead_loan_amount,
                'purpose' => 'Business purpose',
                'term' => 2,
                'repaymentFrequency' => 'Monthly',
                'brokerServiceFee' => $loan->requested_broker_fee
            ],
            
            'applicant' => [
                'creditScore' => $person->comprehensive_credit_score,
                'relationshipStatus' => $person->marital_status
            ],
            
            'residential' => [
                'residenceType' => 'Renting',//$occupancy->residential_situation,
                'timeAtAddressMonths' => round($term_in_months_residential),
                'timeAtAddressYears' => round(($term_in_months_residential/12)),
            ],
            
            'employment' => [
                'occupation' => "Manager",
                'currentEmploymentTimeYears' => round(($term_in_months_employment/12)),
                'currentEmploymentTimeMonths' => round($term_in_months_employment)
            ]
        ];
    }
    
    private function callAPI($payload){
        
        $client = new Client();
        
        $url    = config($this->name.'.rate-estimate.url');
        $aggregator_id = config($this->name.'.aggregator-id');
        $broker_id = config($this->name.'.broker-id');
        $api_key = config($this->name.'.api-key');
        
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
        
        $response = $client->request('POST', $url, $request);
        $response = $response->getBody()->getContents();
        
        return $response;
    }
    
    private function getEnumMapping(){
        $path = CommonHelpers::isWindows() ? self::CONFIG_PATH_WINDOWS . '\enum.php' : self::CONFIG_PATH_LINUX . '/enum.php';
        $enum_map_list = include(base_path($path));
        
        dd($enum_map_list);
        
    }
    
    

}