<?php

namespace App\Http\Controllers\Api\Proxies\Nodifi;

use App\Events\Services\TriggeredService;
use Illuminate\Http\Request;

class AbnController extends NodifiApiController
{
    protected $apiRouteNOD = 'abn-lookups';

    public function run(Request $request)
    {
        if (! empty($response = $this->nodAPICall($this->apiRouteNOD))) {
            event(new TriggeredService('run.abnLookup'));

            return $response;
        }
    }
}
