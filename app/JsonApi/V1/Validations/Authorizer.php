<?php

namespace App\JsonApi\V1\Validations;

use App\JsonApi\V1\FamAuthorizer;

class Authorizer extends FamAuthorizer
{
    protected $resourceType = 'validations';

    // note: overwrite functions here if necessary
}
