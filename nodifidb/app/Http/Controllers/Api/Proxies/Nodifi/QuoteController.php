<?php

namespace App\Http\Controllers\Api\Proxies\Nodifi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use GuzzleHttp\Client;
use App\Http\Helpers\Nodifi\Api\ProxyHelpers;
use App\Models\Application\Application;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

use App\Nodifi\Services\SocietyOneService;
use  App\Http\Controllers\Api\LenderServicesController;

use App\Events\Services\TriggeredService;

class QuoteController extends NodifiApiController
{
    public $nodResponse, $apiDataRequest;

    public function __construct(Request $request = null)
    {
        $this->apiRouteNOD = 'quotes/run';
        parent::__construct($request);
    }

    public function run(Request $request)
    {
        // Log::info('Payload: '.json_encode($this->post_params, JSON_PRETTY_PRINT)); // for debug
        $response = $this->nodAPICall();
        
        if(!empty($response)){
            event(new TriggeredService('run.quote'));
            return $response;
        }
        
    }

    public function runFullApp($application)
    {
        $NOD_request_payload = [
            "data" => [
                "type" => "app-quotes",
                "attributes" => []
            ]
        ];

        $map_columns = config('mapColumns.quotes');
        $primaryType = $application->primaryApplicantType();
        $application_type = $application->calculation()->first()->application_type;

        /*
        * JOY: As discussed with Chris, he temporarily wants to hardcode the values if flow == 'flow-5-5' or 'flow-5-6', requested broker fee $495 and customer rate discount 0.1%
        * FE Team will set this in the platform on Monday afternoon then I will remove these lines of codes
        * ProxyHelper line 237 & 251
        */
        
        $is_unbounce = false;
        
        $flow_statuses = $application->flowStatuses->first();
        
        if ($flow_statuses) {
	        $flow = $flow_statuses->flow;
	        if ($flow->slug == 'flow-5-5' || $flow->slug == 'flow-5-6') {
	
	            $is_unbounce = true;
	        }
        }

        foreach ($map_columns as $key => $data) {

            $relationship = $data['resource'];
            $field = $data['field'];
            $callFunction = $data['function'];

            switch($relationship)
            {
                case "incomes":
                    if($primaryType == "people")
                        $resource = $application->primaryApplicant()->{$relationship}()->get();
                    else
                        $resource = $application->primaryBusiness()->{$relationship}()->get();
                break;
                
                case "occupancies":
                    if($primaryType != "businesses"){
                        
                        $resource = $application->primaryApplicant()->{$relationship}()->get();
                        
                    } else {
                        
                        // get related people (Director, Partner or Trustee) with occupancy
                        $childPartPeople = ProxyHelpers::getBusinessPartablePeople($application);                   
                                            
                        // Log::info('DEBUG Residential Status: '.json_encode($childPartPeople->toArray(), JSON_PRETTY_PRINT)); // for debug
                        if(!empty($childPartPeople)){
                            
                            $business_people = $application->people()
                                            ->where('id', $childPartPeople->child_partable_id)
                                            ->first();
                                            
                            if(!empty($business_people->{$relationship}()->get())){
                                $resource = $business_people->{$relationship}()->get();
                            } else {
                                $resource = null;
                            }  
                                          
                        } else {
                            
                            $resource = null;
                            
                        }
                        
                    }
                break;
                
                case "people":
                    if($primaryType != "businesses"){
                        
                        $resource = $application->primaryApplicant();
                        
                    } else {
                        
                        // get related people (Director, Partner or Trustee) with occupancy
                        $childPartPeople = ProxyHelpers::getBusinessPartablePeople($application);
                                            
                        // Log::info('DEBUG Residential Status: '.json_encode($childPartPeople->toArray(), JSON_PRETTY_PRINT)); // for debug               
                             
                        if(!empty($childPartPeople)){
                            
                            $resource = $application->people()
                                            ->where('id', $childPartPeople->child_partable_id)
                                            ->first();
                                            
                        } else {
                            
                            $resource = null;
                            
                        }
                        
                    }
                break;
                
                default:
                    $resource = $application->{$relationship}()->first();
                break;
            }
            
            if(!empty($resource))
                $NOD_request_payload["data"]["attributes"][$key] = ProxyHelpers::getFieldValue($field,$resource,$callFunction,$application_type,$is_unbounce);

        }

        $this->setPostParams($NOD_request_payload);

        // Log::info('Payload: '.json_encode($this->post_params, JSON_PRETTY_PRINT)); // for debug
        
        $rules = ProxyHelpers::getRequiredFields('quotes');
        $validate = Validator::make($this->post_params, $rules);
        
        if ($validate->fails()) {
            abort(400, $validate->errors()->first());
        } 

        $this->nodResponse = $this->nodAPICall();
        
        $this->apiDataRequest = request()->input();

        //* Check if Settings is in the request
        $results = $this->handleSettings($application);

        
        $application->quote()->updateOrCreate(
            [
                'quoteable_type' => 'applications',
                'quoteable_id' => $application->id,
            ],
            [ 'results' => json_encode($results) ]
        );
        
        event(new TriggeredService('run.quote'));
    }
    
    public function runQuoteSetting($quoteSetting)
    {
        $result = [
            "data" => [
                "type" => "app-quotes",
                "attributes" => []
            ]
        ];

        $map_columns = $quoteSetting->toArray();

        foreach ($map_columns as $key => $data) {

            // * Fix the value of loan product
            if($key == 'loan_product'){
                $data = str_replace('Secured','Asset',$data);
            }

            // * No Motor Vehicle for sub asset type
            if ($key == 'sub_asset_type') {
                if($data == 'Motor Vehicle')
                    $data = "";
            }
            
            if(ProxyHelpers::isNotExclude($key))
                $result["data"]["attributes"][$key] = $data;

        }

        $this->setPostParams($result);

        // Log::info('Payload: '.json_encode($this->post_params, JSON_PRETTY_PRINT)); // for debug

        $this->nodResponse = $this->nodAPICall();
        
        $results = json_encode($this->nodResponse['data']['attributes']['output']);

        $quoteSetting->quote()->updateOrCreate(
            [
                'quoteable_type' => 'quote-settings',
                'quoteable_id' => $quoteSetting->id,
            ],
            [ 'results' => $results ]
        );
    }

    private function handleSettings($application)
    {
        $result = $this->nodResponse['data']['attributes']['output'];
        $nv1Lenders = $this->nodResponse['data']['attributes']['output']['lenders'];
        $result['lenders'] = [];
        
        $includedLenders = $this->getIncludedLenders();
            
        if( empty($includedLenders) ) return $result;
        
        $this->checkExistLenders($includedLenders);
        
        foreach ($includedLenders as $key => $lender) {
            if(isset($nv1Lenders[$lender])){
                $result['lenders'][$lender] = array_merge($result['lenders'], $nv1Lenders[$lender]);
                unset($includedLenders[$key]);
            } else {
                $nonProxyLenders = new LenderServicesController();
                $nonProxyLenders = $nonProxyLenders->run($lender, $application);

                if ($nonProxyLenders) {
                    $result['lenders'] = array_merge($result['lenders'], $nonProxyLenders);
                    unset($includedLenders[$key]);
                }
            }
        }
        
        if(!empty($includedLenders)){
            $result['lenders'] = array_merge($result['lenders'], $this->getNotQuotableResponse($includedLenders));
        }
        
        return $result;
        
    }
    
    private function getIncludedLenders()
    {
        $includedLenders = [];
        
        if ( !isset($this->apiDataRequest['data']['settings']) ) return $includedLenders;
        if( !isset($this->apiDataRequest['data']['settings']['lenders']) ) return $includedLenders;
        
        $payloadLenders = $this->apiDataRequest['data']['settings']['lenders'];
        
        foreach ($payloadLenders as $name => $lender) {
            if($lender['include'] == 'Yes'){
                array_push($includedLenders,$name);
            }
        }
        
        return $includedLenders;    
        
    }
    
    private function getNotQuotableResponse($includedLenders)
    {
        $notQuotableLenders = [];
        
       $prefixes = ["nod-asset-","nod-personal-","api-personal-"];
        
        foreach ($includedLenders as $name) {
            $lenderName = str_replace($prefixes,"",$name);
            $lenderName = ucwords(str_replace("-"," ",$lenderName));
            $lenderLogo = str_replace("-","",$name);
            
            $notQuotableLenders[$name] = [
                "name" => $lenderName,
                "logo-class" => "lender-logo-".$lenderLogo,
                "supporting-docs" => [
                    "Please check with lender."
                ],
                "quotable" => "No"        
            ];
        }
        
        return $notQuotableLenders;
    }
    
    private function checkExistLenders($includedLenders)
    {
        $lenders = config('lenders');
        $lenderKeys = array_reduce($lenders, 'array_merge', array());
        
        foreach ($includedLenders as $lender) {
            if( !in_array($lender,$lenderKeys) ) abort(404, "$lender key does not exist. Please check your lender keys.");
        }
        
    }

}
