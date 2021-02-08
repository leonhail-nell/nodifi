<?php

namespace App\JsonApi\V1\Addresses;

use App\JsonApi\V1\FamAuthorizer;

class Authorizer extends FamAuthorizer
{
    protected $resourceType = 'addresses';

    // note: overwrite functions here if necessary
}
