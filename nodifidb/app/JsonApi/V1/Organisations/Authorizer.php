<?php

namespace App\JsonApi\V1\Organisations;

use App\JsonApi\V1\BaseAuthorizer;

class Authorizer extends BaseAuthorizer
{
    protected $resourceType = 'organisations';

    // note: overwrite functions here if necessary

    public function readUsers($record, $request)
    {
        if (!$this->hasPermission('read', 'users')) {
            $this->forbidden();
        }
    }
}
