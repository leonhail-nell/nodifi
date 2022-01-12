<?php

namespace App\JsonApi\V1\LenderSubs;

use App\JsonApi\V1\FamAuthorizer;

class Authorizer extends FamAuthorizer
{
    protected $resourceType = 'lender-subs';

    // note: overwrite functions here if necessary
}
