<?php

namespace App\JsonApi\V1\MappingResults;

use App\JsonApi\V1\BaseAuthorizer;

class Authorizer extends BaseAuthorizer
{
    protected $resourceType = 'mapping-results';
    
    // note: overwrite functions here if necessary
}
