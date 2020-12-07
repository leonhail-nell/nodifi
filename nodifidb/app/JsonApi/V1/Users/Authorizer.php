<?php

namespace App\JsonApi\V1\Users;

use App\JsonApi\V1\BaseAuthorizer;

class Authorizer extends BaseAuthorizer
{
    // Note: By Default, every request is forbidden unless specified here

    public function read($record, $request)
    {
        $user = array($record->id);

        $this->limitToOwn($user);
    }
}
