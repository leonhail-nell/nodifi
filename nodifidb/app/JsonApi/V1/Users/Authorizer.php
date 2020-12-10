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
        $this->authUserOptional();
    }

    public function update($record, $request)
    {
        $this->authUser();

        // Only admin can do this
        $adminRole = array('1-1');
        $this->limitToRoles($adminRole);
    }

    public function delete($record, $request)
    {
        $this->authUser();

        // Only admin can do this
        $adminRole = array('1-1');
        $this->limitToRoles($adminRole);
    }

    public function readRoles($user, $request)
    {
        $this->authUser();

        $user = array($user->id);
        $this->limitToOwn($user);
    }

    public function readGroups($user, $request)
    {
        $this->authUser();

        $user = array($user->id);
        $this->limitToOwn($user);
    }
}
