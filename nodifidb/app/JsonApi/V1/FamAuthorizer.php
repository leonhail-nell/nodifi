<?php

namespace App\JsonApi\V1;

use App\JsonApi\V1\BaseAuthorizer;

/**
 * note:
 * * Fam resources almost have the same processes. They extend this class
 */
class FamAuthorizer extends BaseAuthorizer
{
    // Note: By Default, every request is forbidden unless specified here

    public function index($type, $request)
    {
        $this->authUserOptional();
    }

    public function read($record, $request)
    {
        $this->limitToOwnIfNotGuestApp($record->application()->first());
    }

    public function create($type, $request)
    {
        $this->authUserOptional();
    }

    public function update($record, $request)
    {
        $this->limitToOwnIfNotGuestApp($record->application()->first());
    }

    public function delete($record, $request)
    {
        $this->authUser();

        // admin and tenant-app-manager
        $this->limitToRoles(['1-1', '2-2']);
    }

    private function limitToOwnIfNotGuestApp($application)
    {
        if ($application->isGuest()) {
            $this->accessible();
        }
        else
        {
            $this->authUser();

            $appCreator = $application->creator()->pluck('id')->toArray();
            $appUsers = $application->users()->pluck('id')->toArray();

            $creatorAndUsers = array_merge($appCreator, $appUsers);

            $this->limitToOwn($creatorAndUsers);
        }
    }
}
