<?php

namespace App\JsonApi\V1\Users;

use App\JsonApi\V1\BaseAuthorizer;

class Authorizer extends BaseAuthorizer
{
    // Note: By Default, every request is forbidden unless specified here

    // todo: start - temp access. update in flex1-2209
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
        $this->accessible();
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

    public function readRoles($user, $request)
    {
        $authUser = $this->authUser();

        // if user is NOT either an admin, tenant-app-manager, or tenant-app-viewer
        $higherRoleIds = ['1-1', '2-1', '2-2'];
        if ($authUser->roles()->whereIn('id', $higherRoleIds)->doesntExist())
        {
            $isAuthUserDifferent = $user->id !== $this->authUser()->id;

            if ($isAuthUserDifferent) {
                $this->forbidden();
            }
        }

        $this->accessible();
    }

}
