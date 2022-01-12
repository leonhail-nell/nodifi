<?php

namespace App\JsonApi\V1\Applications;

use App\JsonApi\V1\FamAuthorizer;

class Authorizer extends FamAuthorizer
{
    protected $resourceType = 'applications';

    public function readUsers($record, $request)
    {
        if (! $this->hasPermission('read', 'users')) {
            $this->forbidden();
        }
    }
}
