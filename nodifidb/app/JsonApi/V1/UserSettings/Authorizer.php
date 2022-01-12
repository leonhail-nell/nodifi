<?php

namespace App\JsonApi\V1\UserSettings;

use App\Http\Helpers\JsonApi\Resources;
use App\JsonApi\V1\BaseAuthorizer;

class Authorizer extends BaseAuthorizer
{
    protected $resourceType = 'user-settings';

    // note: overwrite functions here if necessary

    protected function hasRecordPermission($record, $action, $resource)
    {
        if (parent::hasRecordPermission($record, $action, $resource)) {
            return $this->accessible();
        }

        $accessibleRecords = Resources::getClass('user-settings')::allAccessible($this->authUser);

        return $accessibleRecords->where('id', $record->id)->isNotEmpty() ? $this->accessible() : false;
    }
}
