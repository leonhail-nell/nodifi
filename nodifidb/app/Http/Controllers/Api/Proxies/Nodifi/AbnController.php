<?php

namespace App\Http\Controllers\Api\Proxies\Nodifi;

use App\Events\Services\TriggeredService;
use Illuminate\Http\Request;

class AbnController extends NodifiApiController
{
    protected $apiRouteNOD = 'abn-lookups';

    public function handle(?Request $request = null)
    {
        if (! empty($response = $this->nodAPICall())) {
            event(new TriggeredService('run.abnLookup'));

            return $response;
        }
    }
}
