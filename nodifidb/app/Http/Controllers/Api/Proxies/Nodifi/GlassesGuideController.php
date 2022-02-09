<?php

namespace App\Http\Controllers\Api\Proxies\Nodifi;

use App\Events\Services\TriggeredService;
use Illuminate\Http\Request;

class GlassesGuideController extends NodifiApiController
{
    protected $apiRouteNOD = 'glasses-guides';

    public function run(Request $request)
    {
        if (! empty($response = $this->nodAPICall($this->apiRouteNOD))) {
            event(new TriggeredService('run.glassesGuide'));

            return $response;
        }
    }
}
