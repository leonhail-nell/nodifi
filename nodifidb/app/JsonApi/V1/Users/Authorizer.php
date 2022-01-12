<?php

namespace App\JsonApi\V1\Users;

use App\Http\Helpers\JsonApi\Resources;
use App\JsonApi\V1\BaseAuthorizer;

class Authorizer extends BaseAuthorizer
{
    protected $resourceType = 'users';

    /**
     * note:
     * * overwrote the parent's function to be able to check record level.
     */
    protected function hasRecordPermission($user, $action, $resource)
    {
        if (parent::hasRecordPermission($user, $action, $resource)) {
            return $this->accessible();
        }

        $accessibleUsers = Resources::getClass('users')::allAccessible($this->authUser);

        return $accessibleUsers->where('id', $user->id)->isNotEmpty() ? $this->accessible() : false;
    }
}
