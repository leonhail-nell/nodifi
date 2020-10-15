<?php

namespace App\Http\Controllers\Api\Proxies\Nodifi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use GuzzleHttp\Client;

class GlassesGuideController extends NodifiApiController
{
    public function __construct(Request $request = null)
    {
        $this->apiRouteNOD = 'glasses-guides';
        parent::__construct($request);
    }

    public function run(Request $request)
    {
        
        return $this->nodAPICall($this->apiRouteNOD);
        
    }
}
