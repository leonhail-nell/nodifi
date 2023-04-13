<?php

namespace App\JsonApi\V1\Loans;

use App\JsonApi\V1\FamAuthorizer;

class Authorizer extends FamAuthorizer
{
    protected $resourceType = 'loans';

    // note: overwrite functions here if necessary
}
