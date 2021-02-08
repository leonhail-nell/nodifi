<?php

namespace App\JsonApi\V1\Visas;

use App\JsonApi\V1\BaseAuthorizer;

class Authorizer extends BaseAuthorizer
{
    protected $resourceType = 'visas';

    // note: overwrite functions here if necessary
}
