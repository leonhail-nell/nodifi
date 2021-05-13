<?php

namespace App\JsonApi\V1\QuoteSettings;

use App\JsonApi\V1\BaseAuthorizer;

class Authorizer extends BaseAuthorizer
{
    protected $resourceType = 'quote-settings';

    // note: overwrite functions here if necessary

    /**
     * note:
     * * DEFAULT: Specific records can only be accessed by admins, forbidden access to guests
     * * this function MUST be overwritten if a record should be given access to a user
     * * MUST return a BOOLEAN
     */
    protected function hasRecordPermission($record, $action, $resource): bool
    {
        $owner = $record->owner->id;

        if ($this->checkPermissions($action, $resource, 'all')) {
            return $this->accessible();
        }

        if ($this->checkPermissions($action, $resource, 'organisation'))
        {
            // todo: check if under organisation
        }

        if ($this->checkPermissions($action, $resource, 'group'))
        {
            // todo: check if under group
        }

        if ($this->checkPermissions($action, $resource, 'own'))
        {
            if ($owner == $this->authUser->id) {
                return true;
            }
        }

        return false;
    }
}
