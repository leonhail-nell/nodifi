<?php

namespace App\JsonApi\V1\Validations;

use App\JsonApi\V1\BaseAuthorizer;

class Authorizer extends BaseAuthorizer
{
    protected $resourceType = 'validations';

    // note: overwrite functions here if necessary
}
