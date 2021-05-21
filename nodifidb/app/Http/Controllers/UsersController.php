<?php

namespace App\Http\Controllers;

use App\Http\Helpers\JsonApi\RequestResource;

class UsersController extends JsonApiController
{
    // runs this before the record is created
    protected function creating($request)
    {
        $requestResource = new RequestResource($request);
        $groups = $requestResource->relationships('groups');

        if (empty($groups)) {
            abort(400, "Cannot create user without group");
        }

        parent::creating($request);
    }
}
