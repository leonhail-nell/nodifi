<?php

namespace App\Nodifi\ValidationEngine\Validators;

use App\Http\Helpers\JsonApi\RequestResource;
use App\Http\Helpers\JsonApi\Resources;

class UserStrictRulesValidator extends StrictRulesValidator
{
    public function uniqueActiveEmail(RequestResource $resource) {

        $attributes = $resource->attributes();

        if ( !isset($attributes['email']) ) return;

        $activeEmailDoesntExist = Resources::getClass('users')::where([ 'email' => $attributes['email'], 'active' => 1 ])->doesntExist();

        $this->errorMessage = "Email is already in use.";
        $this->passed       = $activeEmailDoesntExist;
    }

    public function uniqueUsername(RequestResource $resource) {

        $attributes = $resource->attributes();

        if ( !isset($attributes['username']) ) return;

        $usernameDoesntExist = Resources::getClass('users')::where('username', $attributes['username'])->doesntExist();

        $this->errorMessage = "Username is already in use.";
        $this->passed       = $usernameDoesntExist;
    }

    public function passwordIsRequired(RequestResource $resource) {

        $attributes = $resource->attributes();

        $this->errorMessage = "Password is required and must not be empty.";

        if ($resource->requestMethod() == 'create') {
            $this->passed = isset($attributes['password']) && !empty($attributes['password']);
        }
        else if ($resource->requestMethod() == 'update' && array_key_exists('password', $attributes)) {
            $this->passed = !empty($attributes['password']);
        }
    }

    // ! No longer applies as of FLEX1-6441
    // public function orgIsRequiredIfB2B(RequestResource $resource) {

    //     $userSetting = $resource->relationships('user-setting');

    //     if ( empty($userSetting) ) return;

    //     list($type, $id) = collect($userSetting)->first();

    //     $userSetting = Resources::getClass($type)::find($id);
    //     $isB2B = $userSetting->b2b === 1;

    //     $isRelatingToOrg = !empty($resource->relationships('organisation'));

    //     // --------------------------------------------------------------------

    //     $this->errorMessage = "A B2B user must have an organistion.";

    //     if ($resource->requestMethod() == 'create' && $isB2B) {
    //         $this->passed = $isRelatingToOrg;
    //     }
    //     else if ($resource->requestMethod() == 'update' && $isB2B) {

    //         $user = $resource->record();
    //         $this->passed = $user->organisation()->exists() || $isRelatingToOrg;
    //     }
    // }

    // ! No longer applies as of FLEX1-6441
    // public function validateGroupAndOrgRelationship(RequestResource $resource) {

    //     $userSetting = $this->getUserSetting($resource);

    //     if ( $userSetting && $userSetting->b2b === 1) return;

    //     $this->errorMessage = "A B2C user should not belong to an organisation or to any groups.";

    //     if ( in_array($resource->requestMethod(), ['create', 'update']) ) {
    //         $this->passed = empty($resource->relationships('groups')) && empty($resource->relationships('organisation'));
    //     }
    // }

    // ! No longer applies as of FLEX1-6441
    // public function validateGroupsToOrgGroups(RequestResource $resource) {

    //     if (!in_array($resource->requestMethod(), ['create', 'update'])) return;

    //     switch ($resource->requestMethod()) {

    //         case 'create':
    //             $org = $this->getRelated($resource, 'organisation');
    //             $groups = $this->getRelated($resource, 'groups', $singleRecord = false) ?? [];
    //             break;

    //         case 'update':
    //             $user  = $resource->record();
    //             $org = $this->getRelated($resource, 'organisation') ?? $user->organisation;

    //             $groups = $user->groups->pluck('id')->toArray(); // get current user groups
    //             $groups = array_merge($groups, $this->getRelated($resource, 'groups', $singleRecord = false) ?? []); // get groups being added in through the request
    //             break;
    //     }

    //     $this->errorMessage = "Related group(s) should be under the user's organisation.";

    //     foreach($groups as $group) {

    //         $this->passed = $org->groups()->where('id', $group)->exists();

    //         if ( !$this->passed ) break;
    //     }
    // }

    // ! No longer applies as of FLEX1-6441
    // public function cannotUpdateWithActiveGroup(RequestResource $resource) {

    //     $method = $resource->requestMethod();

    //     if ( !in_array($method, ['create', 'update']) ) return;

    //     $data = $resource->relationships('preference');

    //     if ( !empty($data) ) {

    //         list($type, $id) = collect($data)->first();

    //         $preference = Resources::getClass($type)::find($id);
    //     }
    //     else if ($method == 'update') {
    //         $preference = $resource->record()->preference;
    //     }

    //     if ( is_null($preference ?? null) ) return;

    //     $roles        = $resource->relationships('roles');
    //     $groups       = $resource->relationships('groups');
    //     $organisation = $resource->relationships('organisation');

    //     if ( empty($roles) && empty($groups) && empty($organisation) ) return;

    //     $this->errorMessage = "Cannot update User's Role(s), Group(s), or Organisation while user has an active group.";
    //     $this->passed = is_null($preference->activeGroup);
    // }

    // helpers ----------------------------------------

    private function getRelated($resource, $type, $singleRecord = true) {
        $data = $resource->relationships($type);

        if (empty($data)) return null;

        if ($singleRecord) {

            list($type, $id) = collect($data)->first();

            $related = Resources::getClass($type)::find($id);
        }
        else {
            $related = array_map(function ($record) { return $record[1]; }, $data);
        }

        return $related;
    }

    // ! Unused
    // private function getUserSetting($resource) {

    //     switch ($resource->requestMethod()) {

    //         case 'create':
    //             $userSetting = $this->getRelated($resource, 'user-setting');
    //             break;

    //         case 'update':
    //             $user  = $resource->record();
    //             $userSetting = $this->getRelated($resource, 'user-setting') ?? $user->userSetting;
    //             break;
    //     }

    //     return $userSetting;
    // }
}
