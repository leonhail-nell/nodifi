<?php

namespace App\JsonApi\V1\Subscriptions;

use App\JsonApi\V1\FlexAuthorizer;

class Authorizer extends FlexAuthorizer
{
    protected $resourceType = 'subscriptions';

    // note: overwrite functions here if necessary
}
