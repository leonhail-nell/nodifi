<?php

namespace App\JsonApi\V1\Settings;

use App\JsonApi\V1\FamAuthorizer;

class Authorizer extends FamAuthorizer
{
    protected $resourceType = 'settings';

    // note: overwrite functions here if necessary
}
