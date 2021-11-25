<?php

namespace App\JsonApi\V1\Commitments;

use App\JsonApi\V1\BaseAuthorizer;
use Illuminate\Support\Facades\URL;

class Authorizer extends BaseAuthorizer
{
    protected $resourceType = 'commitments';

    // note: overwrite functions here if necessary
}
