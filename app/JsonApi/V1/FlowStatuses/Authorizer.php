<?php

namespace App\JsonApi\V1\FlowStatuses;

use App\JsonApi\V1\FamAuthorizer;

class Authorizer extends FamAuthorizer
{
    protected $resourceType = 'flow-statuses';

    // note: overwrite functions here if necessary
}
