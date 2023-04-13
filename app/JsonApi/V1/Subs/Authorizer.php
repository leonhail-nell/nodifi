<?php

namespace App\JsonApi\V1\Subs;

use App\JsonApi\V1\FamAuthorizer;

class Authorizer extends FamAuthorizer
{
    protected $resourceType = 'subs';

    // note: overwrite functions here if necessary
}
