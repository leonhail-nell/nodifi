<?php

namespace App\Http\Controllers\Api\Proxies\Nodifi;

class AbnController extends NodifiApiController
{
    protected $apiRouteNOD = 'abn-lookups';

    protected $serviceName = 'abnLookup';
}
