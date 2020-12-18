<?php

namespace App\JsonApi\V1\Assets;

use App\JsonApi\V1\FamAuthorizer;

class Authorizer extends FamAuthorizer
{
    protected $resourceType = 'assets';

    // note: overwrite functions here if necessary
}
