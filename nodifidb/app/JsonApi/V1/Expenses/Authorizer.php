<?php

namespace App\JsonApi\V1\Expenses;

use App\JsonApi\V1\FamAuthorizer;

class Authorizer extends FamAuthorizer
{
    protected $resourceType = 'expenses';

    // note: overwrite functions here if necessary
}
