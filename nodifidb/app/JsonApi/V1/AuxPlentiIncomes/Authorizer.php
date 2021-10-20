<?php

namespace App\JsonApi\V1\SubPlentiPeople;

use App\JsonApi\V1\FamAuthorizer;

class Authorizer extends FamAuthorizer
{
    protected $resourceType = 'aux-plenti-incomes';

    // note: overwrite functions here if necessary
}
