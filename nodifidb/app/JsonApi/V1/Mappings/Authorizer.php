<?php

namespace App\JsonApi\V1\Mappings;

use App\JsonApi\V1\BaseAuthorizer;

class Authorizer extends BaseAuthorizer
{
    protected $resourceType = 'mappings';
    
    // note: overwrite functions here if necessary
}
