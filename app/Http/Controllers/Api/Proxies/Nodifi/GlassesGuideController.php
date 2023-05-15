<?php

namespace App\Http\Controllers\Api\Proxies\Nodifi;

use App\Models\Application\EventLog;
use Illuminate\Http\Request;

class GlassesGuideController extends NodifiApiController
{
    protected $apiRouteNOD = 'glasses-guides';

    protected $serviceName = 'glassesGuide';

    public function run(Request $request)
    {
        EventLog::log('glassesguide.view', $request->json()->all());

        return parent::run($request);
    }
}
