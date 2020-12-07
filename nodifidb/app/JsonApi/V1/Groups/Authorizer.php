<?php

namespace App\JsonApi\V1\Groups;

use App\JsonApi\V1\BaseAuthorizer;

class Authorizer extends BaseAuthorizer
{
    // Note: By Default, every request is forbidden unless specified here

    public function read($record, $request)
    {
        $this->authUserOptional();
    }
}
