<?php

namespace App\JsonApi\V1\Flows;

use App\JsonApi\V1\FlexAuthorizer;

class Authorizer extends FlexAuthorizer
{
    protected $resourceType = 'flows';

    // note: overwrite functions here if necessary
}
