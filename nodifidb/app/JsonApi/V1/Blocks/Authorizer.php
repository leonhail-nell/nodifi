<?php

namespace App\JsonApi\V1\Blocks;

use App\JsonApi\V1\FlexAuthorizer;

class Authorizer extends FlexAuthorizer
{
    protected $resourceType = 'blocks';

    // note: overwrite functions here if necessary
}
