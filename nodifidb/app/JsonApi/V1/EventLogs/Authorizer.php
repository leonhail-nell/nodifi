<?php

namespace App\JsonApi\V1\EventLogs;

use App\JsonApi\V1\BaseAuthorizer;

class Authorizer extends BaseAuthorizer
{
    protected $resourceType = 'event-logs';

    // note: overwrite functions here if necessary
}
