<?php

namespace App\JsonApi\V1\People;

use App\JsonApi\V1\FamAuthorizer;

class Authorizer extends FamAuthorizer
{
    protected $resourceType = 'people';

    // note: overwrite functions here if necessary
}
