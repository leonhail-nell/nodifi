<?php

namespace App\JsonApi\V1\AuxPlentiPeople;

use App\JsonApi\V1\FamAuthorizer;

class Authorizer extends FamAuthorizer
{
    protected $resourceType = 'aux-plenti-people';

    // note: overwrite functions here if necessary
}
