<?php

namespace App\JsonApi\V1\UserSettings;

use App\Http\Helpers\JsonApi\Resources;
use App\JsonApi\V1\BaseAuthorizer;

class Authorizer extends BaseAuthorizer
{
    protected $resourceType = 'user-settings';

    // note: overwrite functions here if necessary

    protected function hasRecordPermission($userSetting, $action, $resource)
    {
        if ($this->checkPermissions($action, $resource, 'all')) return $this->accessible();

        if ($this->checkPermissions($action, $resource, 'organisation')) {

            if ( is_a($userSetting->owner, Resources::getClass('users')) ) {

                $user = $userSetting->owner;

                $org = $user->organisation;

                if ( $org && $org->id == $this->authUser->organisation->id ) return $this->accessible();
            }
        }

        if ($this->checkPermissions($action, $resource, 'group')) {

            if ( is_a($userSetting->owner, Resources::getClass('users')) ) {

                $user = $userSetting->owner;

                $groups = $user->groups->isNotEmpty() ? $user->groups->pluck('id')->toArray() : null;

                if ( $groups && $this->authUser->groups->whereIn('id', $groups)->isNotEmpty() ) return $this->accessible();
            }
        }

        if ($this->checkPermissions($action, $resource, 'own')) {

            if ( is_a($userSetting->owner, Resources::getClass('users')) ) {

                $user = $userSetting->owner;

                if ( $user->id == $this->authUser->id ) return $this->accessible();
            }
        }

        return false;
    }
}
