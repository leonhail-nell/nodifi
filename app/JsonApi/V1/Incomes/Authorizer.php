<?php

namespace App\JsonApi\V1\Incomes;

use App\JsonApi\V1\FamAuthorizer;

class Authorizer extends FamAuthorizer
{
    protected $resourceType = 'incomes';

    // note: overwrite functions here if necessary
}
