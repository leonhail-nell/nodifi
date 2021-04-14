<?php

namespace App\Http\Controllers\Api\Proxies\Leads;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use GuzzleHttp\Client;


class ApiController extends Controller
{


    protected $headers = [
        'Accept' => 'application/json',
    ];

    protected $access_token;
    protected $post_params;
    protected $apiRouteNOD;

    protected $nodifi_api_url;

    public function __construct(Request $request = null)
    {
        // $this->nodifi_api_url = config('dat.dat_api_url');
        // $this->access_token   = $this->getAuthToken();
    }


    private function getAuthToken()
    {
        $client = new Client();
        $url    = $this->nodifi_api_url . '/oauth/token';

        $config = config('dat');

        $request = $client->request('POST', $url, [
            'headers'     => $this->headers,
            'form_params' => [
                'client_secret' => $config['dat_client_secret'],
                'username'    => $config['dat_username'],
                'password' => $config['dat_password'],
                'client_id' => $config['dat_client_id'],
                'grant_type' => 'password',
            ]
        ]);

        $response = json_decode($request->getBody()->getContents());

        return $response->access_token;
    }



    public function datAPICall()
    {

        $client = new Client();
        $url    = $this->nodifi_api_url . '/api/v1/' . $this->apiRouteNOD;


        $response = $client->request(
            'GET',
            $url,
            [
                'headers' =>
                [
                    'Authorization' => "Bearer {$this->access_token}"
                ]
            ]
        )->getBody()->getContents();

        $response = json_decode($response, true);


        return $response;
    }

}
