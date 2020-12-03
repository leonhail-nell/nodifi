<?php

namespace App\JsonApi\V1\Applications;

use App\JsonApi\V1\BaseAuthorizer;

class Authorizer extends BaseAuthorizer
{
    // Note: By Default, every request is forbidden unless specified here

    // todo: start - Update in FLEX1-2226
    public function index($type, $request)
    {
        $this->accessible();
    }

    public function read($record, $request)
    {
        $this->accessible();
    }

    public function create($type, $request)
    {
        try {
            $this->authenticate();
        }
        catch(\Illuminate\Auth\AuthenticationException $ex) {
            $this->accessible();
        }
    }

    public function update($record, $request)
    {
        $this->accessible();
    }

    public function delete($record, $request)
    {
        $this->accessible();
    }
    // todo: start - Update in FLEX1-2209

    public function readGroup($application, $request)
    {
        if ($application->creator()->doesntExist() && $application->users()->doesntExist()) {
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
}
