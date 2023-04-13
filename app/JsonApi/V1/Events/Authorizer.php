<?php

namespace App\JsonApi\V1\Events;

use App\JsonApi\V1\BaseAuthorizer;

class Authorizer extends BaseAuthorizer
{
    protected $resourceType = 'events';

    // note: overwrite functions here if necessary
}
