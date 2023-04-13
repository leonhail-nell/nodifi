<?php

namespace App\JsonApi\V1\Occupancies;

use App\JsonApi\V1\FamAuthorizer;

class Authorizer extends FamAuthorizer
{
    protected $resourceType = 'occupancies';

    // note: overwrite functions here if necessary
}
