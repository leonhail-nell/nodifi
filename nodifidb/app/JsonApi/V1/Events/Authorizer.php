<?php

namespace App\JsonApi\V1\Events;

use App\JsonApi\V1\FamAuthorizer;

class Authorizer extends FamAuthorizer
{
    protected $resourceType = 'events';

    // note: overwrite functions here if necessary
}
