<?php

namespace App\JsonApi\V1\Roles;

use App\JsonApi\V1\BaseAuthorizer;

class Authorizer extends BaseAuthorizer
{
    // Note: By Default, every request is forbidden unless specified here

    public function index($type, $request) {
        $this->authUser();
    }

    public function read($record, $request) {
        $this->authUser();
    }
}
