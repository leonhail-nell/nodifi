<?php

namespace App\JsonApi\V1\Businesses;

use App\JsonApi\V1\FamAuthorizer;

class Authorizer extends FamAuthorizer
{
    protected $resourceType = 'businesses';

    // note: overwrite functions here if necessary
}
