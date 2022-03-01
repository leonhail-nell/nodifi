<?php

namespace App\JsonApi\V1\StepStatuses;

use App\JsonApi\V1\FamAuthorizer;

class Authorizer extends FamAuthorizer
{
    protected $resourceType = 'step-statuses';

    // note: overwrite functions here if necessary

    /**
     * note:
     * * overwrote the parent's function to be able to check record level.
     */
    protected function hasRecordPermission($record, $action, $resource)
    {
        $this->application = $record->flowStatus->application()->first();

        return parent::hasRecordPermission($record, $action, $resource);
    }
}
