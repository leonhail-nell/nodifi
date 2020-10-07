<?php

namespace App\Http\Controllers\Api\Proxies\Nodifi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use GuzzleHttp\Client;
use App\Http\Helpers\DataHelpers;
use App\Http\Helpers\Nodifi\Api\QuoteHelpers as ProxyHelper;
use App\Models\Application\Application;

class QuoteController extends NodifiApiController
{
    public function __construct(Request $request = null)
    {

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
        
        $map_columns = config('mapColumns');
        
        $application = Application::find($request->id);
        
        foreach ($map_columns as $key => $data) {
            
            $relationship = $data['resource'];
            $field = $data['field'];
            $callFunction = $data['function'];
            
            switch($relationship)
            {
                case "occupancies":
                case "incomes":
                    $resource = $application->primaryApplicant()->{$relationship}()->get();
                break;
                
                case "people":
                    $resource = $application->primaryApplicant();
                break;
                
                default:
                    $resource = $application->{$relationship}()->first();
                break;
            }
            
            $result["data"]["attributes"][$key] = ProxyHelper::getFieldValue($field,$resource,$callFunction);            
            
        }
        
        $this->setPostParams($result);
        return $this->nodAPICall();
        
    }
    
    public function nodAPICall()
    {       
        $client = new Client();
        $url    = $this->nodifi_api_url . '/v1/quotes/run';

        $req = $client->request('POST', $url, [
            'headers'     => $this->headers,
            'form_params' => $this->post_params
        ]);

        $response = json_decode($req->getBody()->getContents(), true);
        
        $result = DataHelpers::sanitize_keys($response['attributes']);
        
        return [
            "data" => [
                "id" => $response['id'],
                "type" => $response['type'],
                "attributes" => [
                    "output" => $result
                ]
            ]  
        ];
    }

}
