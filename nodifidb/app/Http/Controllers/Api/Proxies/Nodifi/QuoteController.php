<?php

namespace App\Http\Controllers\Api\Proxies\Nodifi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use GuzzleHttp\Client;
use App\Http\Helpers\Nodifi\Api\ProxyHelpers;
use App\Models\Application\Application;
use Illuminate\Support\Facades\Log;

class QuoteController extends NodifiApiController
{
    public function __construct(Request $request = null)
    {
        $this->apiRouteNOD = 'quotes/run';
        parent::__construct($request);
    }

    public function run(Request $request)
    {
        return $this->nodAPICall();
    }

    public function runFullApp(Request $request)
    {
        $result = [
            "data" => [
                "type" => "app-quotes",
                "attributes" => []
            ]
        ];

        $map_columns = config('mapColumns.quotes');

        $application = Application::find($request->id);

        foreach ($map_columns as $key => $data) {

            $relationship = $data['resource'];
            $field = $data['field'];
            $callFunction = $data['function'];
            
            $primaryType = $application->primaryApplicantType();

            switch($relationship)
            {
                case "incomes":
                    if($primaryType == "people")
                        $resource = $application->primaryApplicant()->{$relationship}()->get();
                    else
                        $resource = $application->primaryBusiness()->{$relationship}()->get();
                break;
                
                case "occupancies":
                    if($primaryType != "businesses")
                        $resource = $application->primaryApplicant()->{$relationship}()->get();
                    else
                        $resource = null;
                break;
                
                case "people":
                    $resource = $application->primaryApplicant();
                break;

                default:
                    $resource = $application->{$relationship}()->first();
                break;
            }
            
            if(!empty($resource))
                $result["data"]["attributes"][$key] = ProxyHelpers::getFieldValue($field,$resource,$callFunction);


        }

        $this->setPostParams($result);
       
        // Log::info('Payload: '.json_encode($this->post_params, JSON_PRETTY_PRINT)); // for debug
        
        return $this->nodAPICall();

    }


}
