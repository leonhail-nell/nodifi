<?php

namespace App\JsonApi\V1\Groups;

use App\JsonApi\V1\BaseAuthorizer;

class Authorizer extends BaseAuthorizer
{
    protected $resourceType = 'groups';

    public function readUsers($record, $request)
    {
        if (! $this->hasPermission('read', 'users')) {
            $this->forbidden();
        }
    }
}
