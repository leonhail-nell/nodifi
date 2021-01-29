<?php

namespace App\JsonApi\V1\Components;

use App\JsonApi\V1\FlexAuthorizer;

class Authorizer extends FlexAuthorizer
{
    protected $resourceType = 'components';

    // note: overwrite functions here if necessary
}
