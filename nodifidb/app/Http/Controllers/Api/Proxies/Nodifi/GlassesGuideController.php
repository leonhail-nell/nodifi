<?php

namespace App\Http\Controllers\Api\Proxies\Nodifi;

use App\Events\Services\TriggeredService;
use Illuminate\Http\Request;

class GlassesGuideController extends NodifiApiController
{
    public function __construct(Request $request = null)
    {
        $this->apiRouteNOD = 'glasses-guides';
        parent::__construct($request);
    }

    public function run(Request $request)
    {
        $response = $this->nodAPICall($this->apiRouteNOD);

        if (! empty($response)) {
            event(new TriggeredService('run.glassesGuide'));

            return $response;
        }
    }
}
