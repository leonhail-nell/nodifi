<?php

namespace App\JsonApi\V1\Settings;

use App\JsonApi\V1\FlexAuthorizer;

class Authorizer extends FlexAuthorizer
{
    protected $resourceType = 'settings';

    // note: overwrite functions here if necessary
}
