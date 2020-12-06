<?php

namespace App\JsonApi\V1\Applications;

use App\JsonApi\V1\BaseAuthorizer;

class Authorizer extends BaseAuthorizer
{
    // Note: By Default, every request is forbidden unless specified here

    // todo: start - will update this in FLEX1-2226
    public function index($type, $request)
    {
        $this->authUserOptional();
    }

    public function read($record, $request)
    {
        $this->authUserOptional();
    }

    public function create($type, $request)
    {
        $this->authUserOptional();
    }

    public function update($record, $request)
    {
        $this->accessible();
    }

    public function delete($record, $request)
    {
        $this->accessible();
    }
    // todo: end

    public function readGroup($application, $request)
    {
        $isGuest = $application->creator()->doesntExist() && $application->users()->doesntExist();
        if ($isGuest) {
            $this->accessible();
        }
        else
        {
            $creator = $application->creator()->pluck('id')->toArray();
            $this->limitToOwn($creator);

            $users = $application->users()->pluck('id')->toArray();
            $this->limitToOwn($users);
        }
    }

    public function readUsers($application, $request)
    {
        // note:
        // * for now, this is the definition of a guest app; no creator and no users
        // * add in application isGuest() function
        $isGuest = $application->creator()->doesntExist() && $application->users()->doesntExist();
        if ($isGuest) {
            // ? should we still have a authentication for this
            $this->accessible();
        }
        else
        {
            $appCreator = $application->creator()->pluck('id')->toArray();
            $appUsers = $application->users()->pluck('id')->toArray();

            $appCreatorOrUsers = array_merge($appCreator, $appUsers);

            $this->limitToOwn($appCreatorOrUsers);
        }
    }
}
