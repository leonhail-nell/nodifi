<?php

namespace App\JsonApi\V1\Lenders;

use App\JsonApi\V1\BaseAuthorizer;

class Authorizer extends BaseAuthorizer
{
    protected $resourceType = 'lenders';

    // note: overwrite functions here if necessary
}
