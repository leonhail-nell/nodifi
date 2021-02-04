<?php

namespace App\JsonApi\V1\Users;

use App\JsonApi\V1\BaseAuthorizer;

class Authorizer extends BaseAuthorizer
{
    protected $resourceType = 'users';

    /**
     * note:
     * * overwrote the parent's function to be able to check record level
     */
    protected function hasRecordPermission($record, $action, $resource)
    {
        if ($this->checkPermissions($action, $resource, 'all')) {
            return $this->accessible();
        }

        if ($this->checkPermissions($action, $resource, 'organisation'))
        {
            // todo: update logic. Only Temporary Accessible.
            return $this->accessible();
        }

        if ($this->checkPermissions($action, $resource, 'group'))
        {
            // todo: update logic. Only Temporary Accessible.
            return $this->accessible();
        }

        if ($this->checkPermissions($action, $resource, 'own'))
        {
            $user = $record->id;

            if ($this->authUser->id == $user) {
                return $this->accessible();
            }
        }

        return false;
    }
}
