<?php

namespace App\JsonApi\V1\Parts;

use App\JsonApi\V1\FamAuthorizer;

class Authorizer extends FamAuthorizer
{
    protected $resourceType = 'parts';

    // note: overwrite functions here if necessary
}
