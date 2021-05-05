<?php

namespace App\JsonApi\V1\Softwares;

use App\JsonApi\V1\BaseAuthorizer;

class Authorizer extends BaseAuthorizer
{
    protected $resourceType = 'softwares';
    
    // note: overwrite functions here if necessary
}
