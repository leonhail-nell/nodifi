<?php

namespace App\JsonApi\V1\Users;

use App\JsonApi\V1\BaseAuthorizer;

class Authorizer extends BaseAuthorizer
{
    protected $resourceType = 'users';

    public function index($type, $request)
    {
        /**
         * note:
         * * allow read of user if bypassed
         * * additional protection is added in SchemaHelper and the users/Schema itself
         * * 1) No Attributes are returned
         * * 2) No relationships are returned
         * * 3) Only the IDs are exposed
         */
        $isBypass = config('auth.bypass');

        if ($isBypass) {
            return $this->accessible();
        } else {
            parent::index($type, $request);
        }
    }

    public function read($record, $request)
    {
        /**
         * note:
         * * allow read of user if bypassed
         * * additional protection is added in SchemaHelper and the users/Schema itself
         * * 1) No Attributes are returned
         * * 2) No relationships are returned
         */
        $isBypass = config('auth.bypass');

        if ($isBypass) {
            return $this->accessible();
        } else {
            parent::read($record, $request);
        }
    }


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
