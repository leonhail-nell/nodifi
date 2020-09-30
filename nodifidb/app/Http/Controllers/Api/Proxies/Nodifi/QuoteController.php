<?php

namespace App\Http\Controllers\Api\Proxies\Nodifi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use GuzzleHttp\Client;
use App\Http\Helpers\DataHelpers;

class QuoteController extends NodifiApiController
{
    public function __construct(Request $request = null)
    {

        parent::__construct($request);
    }

    public function run(Request $request)
    {

        $client = new Client();
        $url    = $this->nodifi_api_url . '/v1/quotes/run';

        $req = $client->request('POST', $url, [
            'headers'     => $this->headers,
            'form_params' => $this->post_params
        ]);

        $response = json_decode($req->getBody()->getContents(), true);

        $result = DataHelpers::sanitize_keys($response);

        return $result;
    }

}
