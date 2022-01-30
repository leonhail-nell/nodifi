<?php

namespace App\JsonApi\V1\AuxPlentiLoans;

use App\JsonApi\V1\FamAuthorizer;

class Authorizer extends FamAuthorizer
{
    protected $resourceType = 'aux-plenti-loans';

    // note: overwrite functions here if necessary
}
