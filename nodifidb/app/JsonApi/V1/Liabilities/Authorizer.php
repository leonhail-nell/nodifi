<?php

namespace App\JsonApi\V1\Liabilities;

use App\JsonApi\V1\FamAuthorizer;

class Authorizer extends FamAuthorizer
{
    protected $resourceType = 'liabilities';

    // note: overwrite functions here if necessary
}
