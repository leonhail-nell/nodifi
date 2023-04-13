<?php

namespace App\JsonApi\V1\Steps;

use App\JsonApi\V1\FlexAuthorizer;

class Authorizer extends FlexAuthorizer
{
    protected $resourceType = 'steps';

    // note: overwrite functions here if necessary
}
