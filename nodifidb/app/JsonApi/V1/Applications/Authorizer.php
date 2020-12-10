<?php

namespace App\JsonApi\V1\Applications;

use App\JsonApi\V1\BaseAuthorizer;

class Authorizer extends BaseAuthorizer
{
    // Note: By Default, every request is forbidden unless specified here

    public function index($type, $request)
    {
        $this->authUserOptional();
    }

    public function read($record, $request)
    {
        $this->limitToOwnIfNotGuestApp($record);
    }

    public function create($type, $request)
    {
        $this->authUserOptional();

        if (!$this->isGuest()) {
            // do not allow viewers
            $this->excludeFromRoles(['2-1']);
        }

    }

    public function update($record, $request)
    {
        $this->limitToOwnIfNotGuestApp($record);

        // do not allow viewers
        $this->excludeFromRoles(['2-1']);
    }

    public function delete($record, $request)
    {
        $this->authUserOptional();

        if ($this->isGuest()) {
            $this->forbidden();
        } else {
            // admin and tenant-app-manager
            $this->limitToRoles(['1-1', '2-2']);
        }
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
