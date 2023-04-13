<?php

namespace App\JsonApi\V1\Boxes;

use App\JsonApi\V1\FamAuthorizer;

class Authorizer extends FamAuthorizer
{
    protected $resourceType = 'boxes';

    // note: overwrite functions here if necessary
}
