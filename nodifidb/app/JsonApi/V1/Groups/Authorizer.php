<?php

namespace App\JsonApi\V1\Groups;

use App\JsonApi\V1\BaseAuthorizer;

class Authorizer extends BaseAuthorizer
{
    // Note: By Default, every request is forbidden unless specified here

    public function index($type, $request)
    {
       $this->authUserOptional();
    }

    public function read($record, $request)
    {
       $this->authUserOptional();
    }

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

    public function readUsers($group, $request)
    {
        $this->authUser();

        $users = $group->users()->pluck('id')->toArray();
        $this->limitToOwn($users);
    }
}
