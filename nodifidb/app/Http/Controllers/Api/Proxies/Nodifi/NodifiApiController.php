<?php

namespace App\Http\Controllers\Api\Proxies\Nodifi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use GuzzleHttp\Client;

class NodifiApiController extends Controller
{

    protected $headers = [
        'Accept' => 'application/json',
    ];

    protected $token;
    protected $post_params;

    protected $nodifi_api_url;

    public function __construct(Request $request = null)
    {
        $this->nodifi_api_url = env('NODIFI_API_URL');
        $this->token          = $this->getAuthToken();

        if(isset($request['attributes'])) {
            $this->setPostParams($request['attributes']);
        } else {
            $this->setPostParams($request->input());
        }
    }

    private function setPostParams($reqInputs)
    {
        $reqInputs = (isset($reqInputs['data']['attributes']['glasses-data'])) ? $reqInputs['data']['attributes']['glasses-data'] : $reqInputs;
        
        $inputs = [];
        foreach($reqInputs as $k => $v) {
            $inputs[$k] = $v;
        }
        $inputs['token'] = $this->token;
        $this->post_params = $inputs;
    }

    private function getAuthToken()
    {
        $client = new Client();
        $url    = $this->nodifi_api_url . '/login';

        $request = $client->request('POST', $url, [
            'headers'     => $this->headers,
            'form_params' => [
                'token'    => env('NODIFI_JWT_TOKEN'),
                'email'    => env('NODIFI_USERNAME'),
                'password' => env('NODIFI_PASSWORD')
            ]
        ]);

        $response = json_decode($request->getBody()->getContents());

        return $response->data->token;
    }

}
