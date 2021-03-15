<?php

namespace App\JsonApi\V1\UserSettings;

use App\JsonApi\V1\FamAuthorizer;

class Authorizer extends FamAuthorizer
{
    protected $resourceType = 'user-settings';

    // note: overwrite functions here if necessary
}
