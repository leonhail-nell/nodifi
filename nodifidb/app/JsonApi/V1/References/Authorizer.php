<?php

namespace App\JsonApi\V1\References;

use App\JsonApi\V1\FamAuthorizer;

class Authorizer extends FamAuthorizer
{
    protected $resourceType = 'references';

    // note: overwrite functions here if necessary
}
