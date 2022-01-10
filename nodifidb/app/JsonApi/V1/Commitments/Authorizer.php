<?php

namespace App\JsonApi\V1\Commitments;

use App\JsonApi\V1\FamAuthorizer;

class Authorizer extends FamAuthorizer
{
    protected $resourceType = 'commitments';

    // note: overwrite functions here if necessary
}
