<?php

namespace App\JsonApi\V1\Purchases;

use App\JsonApi\V1\FamAuthorizer;

class Authorizer extends FamAuthorizer
{
    protected $resourceType = 'purchases';

    // note: overwrite functions here if necessary
}
