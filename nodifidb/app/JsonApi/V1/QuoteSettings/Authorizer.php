<?php

namespace App\JsonApi\V1\QuoteSettings;

use App\Http\Helpers\JsonApi\Resources;
use App\JsonApi\V1\BaseAuthorizer;

class Authorizer extends BaseAuthorizer
{
    protected $resourceType = 'quote-settings';

    // note: overwrite functions here if necessary

    /**
     * note:
     * * DEFAULT: Specific records can only be accessed by admins, forbidden access to guests
     * * this function MUST be overwritten if a record should be given access to a user
     * * MUST return a BOOLEAN.
     */
    protected function hasRecordPermission($record, $action, $resource): bool
    {
        if (parent::hasRecordPermission($record, $action, $resource)) {
            return $this->accessible();
        }

        $accessibleRecords = Resources::getClass('quote-settings')::allAccessible($this->authUser);

        return $accessibleRecords->where('id', $record->id)->isNotEmpty() ? $this->accessible() : false;
    }
}
