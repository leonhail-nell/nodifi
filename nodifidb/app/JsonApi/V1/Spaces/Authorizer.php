<?php

namespace App\JsonApi\V1\Spaces;

use App\JsonApi\V1\FlexAuthorizer;

class Authorizer extends FlexAuthorizer
{
    protected $resourceType = 'spaces';

    // note: overwrite functions here if necessary
}
