<?php

namespace App\Nodifi\ValidationEngine\Validators;

use App\Http\Helpers\JsonApi\RequestResource;
use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\Group;
use App\User;

class ApplicationStrictRulesValidator extends StrictRulesValidator
{
    public function validateOwner(RequestResource $application)
    {
        $owner = $application->relationships('owner');

        if ($application->requestMethod() == 'update') {
            $app = $application->record();

            if ($app->owner) {
                $this->errorMessage = 'Cannot change owner of application.';
                $this->passed = empty($owner);
            }

            if (! $this->passed) {
                return;
            }
        }

        if (empty($owner)) {
            return;
        }

        [$type, $id] = collect($owner)->first();

        $accessibleUsers = Resources::getClass($type)::allAccessible($this->authUser);

        $this->errorMessage = 'Forbidden Access. User cannot be the owner of this application.';
        $this->passed = $accessibleUsers->where('id', $id)->isNotEmpty();
    }

    public function validateUsers(RequestResource $application)
    {
        $users = $application->relationships('users');

        if (empty($users)) {
            return;
        }

        $accessibleUsers = User::allAccessible($this->authUser);

        foreach ($users as $user) {
            [$type, $id] = $user;

            $this->passed = $accessibleUsers->where('id', $id)->isNotEmpty();

            if ($this->passed === false) {
                $this->errorMessage = "Forbidden Access. Cannot relate user ({$id}) to application.";

                break;
            }
        }
    }

    public function relatableGroup(RequestResource $application)
    {
        $group = $application->relationships('group');

        if (empty($group)) {
            return;
        }

        if ($isGuest = is_null($this->authUser) || // is guest
            ! $this->authUser->userSetting()->first()->b2b || // is b2c user
             $this->authUser->hasPermission(['create', 'update'], 'applications', 'all')) { // is b2b user with high enough authorisation
            return; // can relate to any group
        }

        [$type, $id] = collect($group)->first();

        $this->errorMessage = "Forbidden Access. Cannot relate group ({$id}) to application.";
        $this->passed = $this->authUser->groups->where('id', $id)->isNotEmpty();
    }

    public function groupCannotChange(RequestResource $application)
    {
        $group = $application->relationships('group');

        if (empty($group) || $application->requestMethod() !== 'update') {
            return;
        }

        $app = $application->record();

        if ($app->group) {
            $this->errorMessage = 'Cannot change group of application.';
            $this->passed = empty($group);
        }
    }

    public function canGroupOwnApps(RequestResource $application)
    {
        $group = $application->relationships('group');

        if (empty($group)) {
            return;
        }

        [$type, $id] = collect($group)->first();
        $group = Group::find($id);

        $this->errorMessage = "Cannot relate. Group ({$id}) cannot have applications.";
        $this->passed = $group->canOwnApps();
    }
}
