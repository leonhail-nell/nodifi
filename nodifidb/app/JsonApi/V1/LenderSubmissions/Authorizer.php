<?php

namespace App\JsonApi\V1\LenderSubmissions;

use App\JsonApi\V1\FamAuthorizer;

class Authorizer extends FamAuthorizer
{
    protected $resourceType = 'lender-submissions';

    // note: overwrite functions here if necessary
}
