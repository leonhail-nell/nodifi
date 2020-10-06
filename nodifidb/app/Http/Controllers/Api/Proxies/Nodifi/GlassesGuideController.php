<?php

namespace App\Http\Controllers\Api\Proxies\Nodifi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use GuzzleHttp\Client;

class GlassesGuideController extends NodifiApiController
{
    public function __construct(Request $request = null)
    {
        parent::__construct($request);
    }

    public function run(Request $request)
    {
        $client = new Client();
        $url    = $this->nodifi_api_url . '/v1/glasses-guides';

        $req = $client->request('POST', $url, [
            'headers'     => $this->headers,
            'form_params' => $this->post_params
        ]);

        return response()->json(json_decode($req->getBody()->getContents()));
    }
}
