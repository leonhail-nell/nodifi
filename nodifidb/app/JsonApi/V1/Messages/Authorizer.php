<?php

namespace App\JsonApi\V1\Messages;

use App\JsonApi\V1\FamAuthorizer;

class Authorizer extends FamAuthorizer
{
    protected $resourceType = 'messages';

    // note: overwrite functions here if necessary
}
