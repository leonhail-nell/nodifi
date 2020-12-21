<?php

namespace App\JsonApi\V1\FlowStatuses;

use App\JsonApi\V1\FlexAuthorizer;

class Authorizer extends FlexAuthorizer
{
    protected $resourceType = 'flow-statuses';

    // note: overwrite functions here if necessary
}
