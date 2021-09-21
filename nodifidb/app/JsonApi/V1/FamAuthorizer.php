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
        // note: child classes can set the application, so we check if it is set.
        $application = $this->application ?? ($resource == 'applications' ? $record : $record->application()->first());

        if ($this->checkPermissions($action, $resource, 'all')) {
            return $this->accessible();
        }

        if ($application->isGuest() && $this->checkPermissions($action, $resource, 'guest'))
        {
            return $this->accessible();
        }

        if ($this->checkPermissions($action, $resource, 'organisation'))
        {
            $appGroup = $application->group;

            if ( $appGroup->organisation && ($appGroup->organisation->id === $this->authUser->organisation->id) ) {
                return $this->accessible();
            }
        }

        if ($this->checkPermissions($action, $resource, 'group'))
        {
            $appGroup = $application->group;

            if ( $this->authUser->groups()->where('id', $appGroup->id)->exists() ) {
                return $this->accessible();
            }
        }

        if ($this->checkPermissions($action, $resource, 'own'))
        {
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
