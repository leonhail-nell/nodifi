<?php

namespace App\JsonApi\V1\Roles;

use App\JsonApi\V1\BaseAuthorizer;

class Authorizer extends BaseAuthorizer
{
    protected $resourceType = 'roles';

    public function create($type, $request)
    {
        $this->forbidden();
    }

    public function update($record, $request)
    {
        $this->forbidden();
    }

    public function delete($record, $request)
    {
        $this->forbidden();
    }

    public function readUsers($record, $request)
    {
        if (! $this->hasPermission('read', 'users')) {
            $this->forbidden();
        }
    }
}
