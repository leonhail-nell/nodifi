<?php

namespace App\JsonApi\V1\Bids;

use App\JsonApi\V1\FamAuthorizer;

class Authorizer extends FamAuthorizer
{
    protected $resourceType = 'bids';

    // note: overwrite functions here if necessary
}
