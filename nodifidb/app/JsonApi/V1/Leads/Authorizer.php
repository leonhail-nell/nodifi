<?php

namespace App\JsonApi\V1\Leads;

use App\JsonApi\V1\FamAuthorizer;

class Authorizer extends FamAuthorizer
{
    protected $resourceType = 'leads';

    // note: overwrite functions here if necessary
}
