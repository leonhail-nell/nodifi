<?php

namespace App\JsonApi\V1\UserSettings;

use App\JsonApi\V1\BaseAuthorizer;

class Authorizer extends BaseAuthorizer
{
    protected $resourceType = 'user-settings';

    // note: overwrite functions here if necessary
}
