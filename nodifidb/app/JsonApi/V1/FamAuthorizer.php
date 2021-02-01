<?php

namespace App\JsonApi\V1;

use App\JsonApi\V1\BaseAuthorizer;

/**
 * note:
 * * Fam resources almost have the same processes. They extend this class
 */
class FamAuthorizer extends BaseAuthorizer
{
    protected $resourceType;
    protected $application;

    /**
     * note:
     * * overwrote the parent's function to be able to check record level
     */
    protected function hasRecordPermission($record, $action, $resource)
    {
        $application = $this->application ?? ($resource == 'applications' ? $record : $record->application()->first());

        if ($application->isGuest() && $this->checkPermissions($action, $resource, 'guest')) {
            return $this->accessible();
        }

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
            // todo: use $application->mine()

            $creatorAndUsers = array_merge(
                $application->creator()->pluck('id')->toArray(),
                $application->users()->pluck('id')->toArray()
            );

            if (in_array($this->authUser->id, $creatorAndUsers)) {
                return $this->accessible();
            }
        }

        return false;
    }
}
