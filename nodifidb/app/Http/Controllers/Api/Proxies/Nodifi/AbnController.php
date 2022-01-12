<?php

namespace App\Http\Controllers\Api\Proxies\Nodifi;

use App\Events\Services\TriggeredService;
use Illuminate\Http\Request;

class AbnController extends NodifiApiController
{
    public function __construct(Request $request = null)
    {
        $this->apiRouteNOD = 'abn-lookups';
        parent::__construct($request);
    }

    public function run(Request $request)
    {
        $response = $this->nodAPICall($this->apiRouteNOD);

        if (! empty($response)) {
            event(new TriggeredService('run.abnLookup'));

            return $response;
        }
    }
}
