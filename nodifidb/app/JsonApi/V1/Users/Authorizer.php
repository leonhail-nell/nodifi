<?php

namespace App\JsonApi\V1\Users;

use App\JsonApi\V1\BaseAuthorizer;

class Authorizer extends BaseAuthorizer
{
    // Note: By Default, every request is forbidden unless specified here

    // todo: start - Update in FLEX1-2209
    public function index($type, $request)
    {
        $this->accessible();
    }

    public function read($record, $request)
    {
        $this->accessible();
    }

    public function create($type, $request)
    {
        $this->accessible();
    }

    public function update($record, $request)
    {
        $this->accessible();
    }

    public function delete($record, $request)
    {
        $this->accessible();
    }
    // todo: end

    public function readRoles($user, $request)
    {
        $user = array($user->id);
        $this->limitToOwn($user);
    }

    public function readGroups($user, $request)
    {
        $user = array($user->id);
        $this->limitToOwn($user);
    }
}
