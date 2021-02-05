<?php

namespace App\JsonApi\V1\Layouts;

use App\JsonApi\V1\FlexAuthorizer;

class Authorizer extends FlexAuthorizer
{
    protected $resourceType = 'layouts';

    // note: overwrite functions here if necessary
}
