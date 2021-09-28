<?php

namespace App\Http\Controllers\Api\Proxies\Nodifi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use GuzzleHttp\Client;
use App\Http\Helpers\Nodifi\Api\ProxyHelpers;
use App\Models\Application\Application;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class QuoteController extends NodifiApiController
{
    public function __construct(Request $request = null)
    {
        $this->apiRouteNOD = 'quotes/run';
        parent::__construct($request);
    }

    public function run(Request $request)
    {
        // Log::info('Payload: '.json_encode($this->post_params, JSON_PRETTY_PRINT)); // for debug
        return $this->nodAPICall();
    }

    public function runFullApp($application)
    {
        $result = [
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
                        
                        // get related people (Director or Partner) with occupancy
                        $childPartPeople = $application->parts()->where('child_partable_type','people')
                                            ->whereIn('kind_id', ['3-4', '3-7'])
                                            ->whereNotNull('child_partable_id')
                                            ->first();                    
                                            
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
                            
                            //get related people (Trustee)
                            $childPartTrusteePeople = $application->parts()->where('child_partable_type','people')
                                            ->whereIn('kind_id', ['3-13'])
                                            ->whereNotNull('child_partable_id')
                                            ->first();
                                            
                            if(!empty($childPartTrusteePeople)){
                                
                                $business_trustee_people = $application->people()
                                            ->where('id', $childPartTrusteePeople->child_partable_id)
                                            ->first();
                                            
                                if(!empty($business_trustee_people->{$relationship}()->get())){
                                    $resource = $business_trustee_people->{$relationship}()->get();
                                } else {
                                    $resource = null;
                                }
                               
                                            
                            } else {
                                $resource = null;
                            }
                            
                        }
                        
                    }
                break;
                
                case "people":
                    if($primaryType != "businesses"){
                        
                        $resource = $application->primaryApplicant();
                        
                    } else {
                        
                        // get related people (Director or Partner)
                        $childPartPeople = $application->parts()->where('child_partable_type','people')
                                            ->whereIn('kind_id', ['3-4', '3-7'])
                                            ->whereNotNull('child_partable_id')
                                            ->first();
                                            
                        // Log::info('DEBUG Residential Status: '.json_encode($b->toArray(), JSON_PRETTY_PRINT)); // for debug               
                             
                        if(!empty($childPartPeople)){
                            
                            $resource = $application->people()
                                            ->where('id', $childPartPeople->child_partable_id)
                                            ->first();
                                            
                        } else {
                            
                            //get related people (Trustee)
                            $childPartTrusteePeople = $application->parts()->where('child_partable_type','people')
                                            ->whereIn('kind_id', ['3-13'])
                                            ->whereNotNull('child_partable_id')
                                            ->first();
                                            
                            if(!empty($childPartTrusteePeople)){
                                
                                $resource = $application->people()
                                            ->where('id', $childPartTrusteePeople->child_partable_id)
                                            ->first();
                                            
                            } else {
                                $resource = null;
                            }
                            
                        }
                        
                    }
                break;
                
                case "purchases":
                    if($field == "required_loan_amount"){
                        $resource = $application->{$relationship}()->get();
                    } else {
                        $resource = $application->{$relationship}()->first();
                    }
                break;

                default:
                    $resource = $application->{$relationship}()->first();
                break;
            }
            
            if(!empty($resource))
                $result["data"]["attributes"][$key] = ProxyHelpers::getFieldValue($field,$resource,$callFunction,$application_type,$is_unbounce);

        }

        $this->setPostParams($result);

        // Log::info('Payload: '.json_encode($this->post_params, JSON_PRETTY_PRINT)); // for debug
        
        $rules = ProxyHelpers::getRequiredFields('quotes');
        $validate = Validator::make($this->post_params, $rules);
        
        if ($validate->fails()) {
            abort(400, $validate->errors()->first());
        } 

        $nodResponse = $this->nodAPICall();
        $results = json_encode($nodResponse['data']['attributes']['output']);

        $application->quote()->updateOrCreate(
            [
                'quoteable_type' => 'applications',
                'quoteable_id' => $application->id,
            ],
            [ 'results' => $results ]
        );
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

        $nodResponse = $this->nodAPICall();
        
        $results = json_encode($nodResponse['data']['attributes']['output']);

        $quoteSetting->quote()->updateOrCreate(
            [
                'quoteable_type' => 'quote-settings',
                'quoteable_id' => $quoteSetting->id,
            ],
            [ 'results' => $results ]
        );
    }


}
