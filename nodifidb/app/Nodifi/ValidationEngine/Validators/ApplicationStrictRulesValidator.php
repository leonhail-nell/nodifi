<?php

namespace App\Nodifi\ValidationEngine\Validators;

use App\Http\Helpers\JsonApi\RequestResource;
use App\Http\Helpers\JsonApi\Resources;

class ApplicationStrictRulesValidator extends StrictRulesValidator
{
    public function validateOwner(RequestResource $application) {

        $owner = $application->relationships('owner');

        if ($application->requestMethod() == 'update') {

            $app = $application->record();

            if ( $app->owner ) {
                $this->errorMessage = "Cannot change owner of application.";
                $this->passed = empty($owner);
            }

            if (!$this->passed) return;
        }

        if (empty($owner)) return;

        list($type, $id) = collect($owner)->first();

        $accessibleUsers = Resources::getClass($type)::allAccessible($this->authUser);

        $this->errorMessage = 'Forbidden Access. User cannot be the owner of this application.';
        $this->passed       = $accessibleUsers->where('id', $id)->isNotEmpty();
    }

    public function validateUsers(RequestResource $application) {

        $users = $application->relationships('users');

        if (empty($users)) return;

        $accessibleUsers = Resources::getClass('users')::allAccessible($this->authUser);

        foreach($users as $user) {

            list($type, $id) = $user;

            $this->passed = $accessibleUsers->where('id', $id)->isNotEmpty();

            if ( $this->passed === false ) {

                $this->errorMessage = "Forbidden Access. Cannot relate user ($id) to application.";

                break;
            }
        }
    }

    public function relatableGroup(RequestResource $application) {

        $group = $application->relationships('group');

        if ( empty($group) ) return;

        if ( $isGuest = is_null($this->authUser) ||
             $this->authUser->hasPermission(['create', 'update'], 'applications', 'all')) return;

        list($type, $id) = collect($group)->first();

        $groups      = $this->authUser->groups;
        $userSetting = $this->authUser->userSetting;

        // if auth user is b2c or there aren't any groups
        if (($userSetting && $userSetting->b2b === 0) || $groups->isEmpty()) return;

        $this->errorMessage = "Forbidden Access. Cannot relate group ($id) to application.";
        $this->passed = $groups->where('id', $id)->isNotEmpty();
    }

    public function groupCannotChange(RequestResource $application) {

        $group = $application->relationships('group');

        if (empty($group) || $application->requestMethod() !== 'update') return;

        $app = $application->record();

        if ( $app->group ) {
            $this->errorMessage = "Cannot change group of application.";
            $this->passed = empty($group);
        }
    }

    public function canGroupOwnApps(RequestResource $application) {

        $group = $application->relationships('group');

        if ( empty($group) ) return;

        list($type, $id) = collect($group)->first();
        $group = Resources::getClass('groups')::find($id);

        $this->errorMessage = "Cannot relate. Group ($id) cannot have applications.";
        $this->passed = $group->canOwnApps();
    }
}
