<?php

namespace App\JsonApi\V1\MappingResults;

use App\JsonApi\V1\FamAuthorizer;

class Authorizer extends FamAuthorizer
{
    protected $resourceType = 'mapping-results';

    // note: overwrite functions here if necessary
}
