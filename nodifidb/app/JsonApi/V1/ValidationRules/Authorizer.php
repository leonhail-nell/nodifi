<?php

namespace App\JsonApi\V1\ValidationRules;

use App\JsonApi\V1\BaseAuthorizer;

class Authorizer extends BaseAuthorizer
{
    protected $resourceType = 'validation-rules';

    // note: overwrite functions here if necessary
}
