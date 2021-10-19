<?php

namespace App\JsonApi\V1\SubPlentiPeople;

use App\JsonApi\V1\FamAuthorizer;

class Authorizer extends FamAuthorizer
{
    protected $resourceType = 'sub-plenti-people';

    // note: overwrite functions here if necessary
}
