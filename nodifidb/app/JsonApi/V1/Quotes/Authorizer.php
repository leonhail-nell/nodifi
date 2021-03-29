<?php

namespace App\JsonApi\V1\Quotes;

use App\JsonApi\V1\BaseAuthorizer;

class Authorizer extends BaseAuthorizer
{
    protected $resourceType = 'quotes';

    // note: overwrite functions here if necessary
}
