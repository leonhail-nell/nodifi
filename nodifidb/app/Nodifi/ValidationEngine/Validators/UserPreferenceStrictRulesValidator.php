<?php

namespace App\Nodifi\ValidationEngine\Validators;

use App\Http\Helpers\JsonApi\RequestResource;
use App\Http\Helpers\JsonApi\Resources;

class UserPreferenceStrictRulesValidator extends Validator
{
    private $errorMessage = 'Error in Validation';

    // - NOT USED
    public function validate($record, $rule): bool {
       return false;
    }

    public function validateRequest(RequestResource $resource, $rule): void
    {
        $validation = $rule->data['validation'];

        if (method_exists($this, $validation)) {

            $this->$validation($resource);
            $this->message = $this->makeMessage($this->passed, $this->errorMessage);
        }
        else {
            abort(404, "Error in User Preference Validation. Validation [$validation] does not exist.");
        }
    }

    protected function canRelateGroup(RequestResource $resource) {

        if ($resource->requestMethod() == 'create') {

            $group = $resource->relationships('active-group');
            $user  = $resource->relationships('user');

            if (empty($group) || empty($user)) return;

            list($gType, $groupId) = collect($group)->first();
            list($uType, $userId)  = collect($user)->first();

            $user = Resources::getClass($uType)::find($userId);
        }
        else if ($resource->requestMethod() == 'update') {

            $_getRecord = function($relationship) use ($resource) {

                $userPreference = $resource->record();

                $data = $resource->relationships($relationship);

                if (!empty($data)) {

                    list($type, $id) = collect($data)->first();
                    $record = Resources::getClass($type)::find($id);
                }

                $relationship = str_replace('-', '', lcfirst(ucwords($relationship, '-')));

                return $record ?? $userPreference->$relationship;
            };

            $group = $_getRecord('active-group');
            $user  = $_getRecord('user');

            if (is_null($group) || is_null($user)) return;

            $groupId = $group->id;
        }

        $userSetting = $user->userSetting;
        $userGroups  = $user->groups->merge($user->organisation->groups ?? collect([]))->unique();

        $this->passed = $userSetting->b2b === 1 && !is_null($userGroups->find($groupId));

        if ($userSetting->b2b === 0) {
            $this->errorMessage = 'Forbidden Access. B2C User cannot be related to any groups.';
        }
        else if ( is_null($userGroups->find($groupId)) ) {
            $this->errorMessage = 'Forbidden Access. User cannot be related to the active group.';
        }
    }
}
