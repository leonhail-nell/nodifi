<?php

namespace App\JsonApi\V1\EventLogs;

use App\JsonApi\V1\FamAuthorizer;

class Authorizer extends FamAuthorizer
{
    protected $resourceType = 'event-logs';

    // note: overwrite functions here if necessary
}
