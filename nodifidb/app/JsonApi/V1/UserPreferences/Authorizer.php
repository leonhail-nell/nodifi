<?php

namespace App\JsonApi\V1\UserPreferences;

use App\Http\Helpers\JsonApi\Resources;
use App\JsonApi\V1\BaseAuthorizer;

class Authorizer extends BaseAuthorizer
{
    protected $resourceType = 'user-preferences';

    /**
     * note:
     * * overwrote the parent's function to be able to check record level.
     */
    protected function hasRecordPermission($record, $action, $resource)
    {
        if (parent::hasRecordPermission($record, $action, $resource)) {
            return $this->accessible();
        }

        $accessibleRecords = Resources::getClass('user-preferences')::allAccessible($this->authUser);

        return $accessibleRecords->where('id', $record->id)->isNotEmpty() ? $this->accessible() : false;
    }
}
