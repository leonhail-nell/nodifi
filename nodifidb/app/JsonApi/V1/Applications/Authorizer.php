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
        $this->limitToOwnIfNotGuest($record);
    }

    public function create($type, $request)
    {
        $this->authUserOptional();
    }

    public function update($record, $request)
    {
        $this->limitToOwnIfNotGuest($record);
    }

    public function delete($record, $request)
    {
        // admin and tenant-app-manager
        $this->limitToRoles(['1-1', '2-2']);
    }

    private function limitToOwnIfNotGuest($application)
    {
        if ($application->isGuest()) {
            $this->accessible();
        }
        else
        {
            $appCreator = $application->creator()->pluck('id')->toArray();
            $appUsers = $application->users()->pluck('id')->toArray();

            $creatorAndUsers = array_merge($appCreator, $appUsers);

            $this->limitToOwn($creatorAndUsers);
        }
    }
}
