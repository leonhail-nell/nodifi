<?php

namespace App\JsonApi\V1\StepStatuses;

use App\JsonApi\V1\FlexAuthorizer;

class Authorizer extends FlexAuthorizer
{
    protected $resourceType = 'step-statuses';

    // note: overwrite functions here if necessary
}
