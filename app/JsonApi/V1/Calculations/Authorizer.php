<?php

namespace App\JsonApi\V1\Calculations;

use App\JsonApi\V1\FamAuthorizer;

class Authorizer extends FamAuthorizer
{
    protected $resourceType = 'calculations';

    // note: overwrite functions here if necessary
}
