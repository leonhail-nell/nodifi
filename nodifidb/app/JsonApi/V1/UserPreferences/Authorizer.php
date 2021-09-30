<?php

namespace App\JsonApi\V1\UserPreferences;

use App\JsonApi\V1\BaseAuthorizer;

class Authorizer extends BaseAuthorizer
{
    protected $resourceType = 'user-preferences';

    /**
     * note:
     * * overwrote the parent's function to be able to check record level
     */
    protected function hasRecordPermission($userPreference, $action, $resource)
    {
        $user = $userPreference->user;

        if (is_null($user) || $this->checkPermissions($action, $resource, 'all')) {
            return $this->accessible();
        }

        if ($this->checkPermissions($action, $resource, 'organisation'))
        {
            $authOrg = $this->authUser->organisation;

            $isUserUnderOrg = !is_null($authOrg->users->find($user));

            if ( $isUserUnderOrg ) {
                return $this->accessible();
            }
        }

        if ($this->checkPermissions($action, $resource, 'own'))
        {
            $user = $user->id;

            if ($this->authUser->id == $user) {
                return $this->accessible();
            }
        }

        return false;
    }
}
