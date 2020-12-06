<?php

namespace App\JsonApi\V1\Users;

use App\JsonApi\V1\BaseAuthorizer;

class Authorizer extends BaseAuthorizer
{
    // Note: By Default, every request is forbidden unless specified here

    public function index($type, $request)
    {
        $this->authUser();
    }

    public function read($record, $request)
    {
        $this->authUser();

        $user = array($record->id);
        $this->limitToOwn($user);
    }

    public function create($type, $request)
    {
        // needs more work
        $this->accessible();
    }

    public function update($record, $request)
    {
        // Only admin can do this
        $adminRole = array('1-1');
        $this->limitToRoles($adminRole);
    }

    public function delete($record, $request)
    {
        // Only admin can do this
        $adminRole = array('1-1');
        $this->limitToRoles($adminRole);
    }

}
