<?php

namespace App\Nodifi\ValidationEngine\Validators;

use App\Http\Helpers\JsonApi\RequestResource;
use App\Http\Helpers\JsonApi\Resources;

class UserSettingStrictRulesValidator extends Validator
{
    // - NOT USED
    public function validate($record, $rule): bool {
       return false;
    }

    public function validateRequest(RequestResource $resource, $rule): void
    {
        $attributes = $resource->attributes();
        $validation = $rule->data['validation'];

        if (method_exists($this, $validation)) {
            $this->$validation($attributes, $resource);
        } else {
            abort(404, "Error in User-Setting Validation. Validation [$validation] does not exist.");
        }
    }

    protected function userMustHaveOrgIfB2B($attributes, $resource) {

        $isB2B = array_key_exists('b2b', $attributes) && $attributes['b2b'] === 1;
        $checkOwnerRelationship = function($owner) {

            list($type, $id) = collect($owner)->first();

            if ($type == 'users') {

                $user = Resources::getClass($type)::find($id);
                $this->passed = $user->organisation()->exists();
            }
        };

        // * A B2B user-setting can be created and related to a user who's related to an organisation
        if ($resource->requestMethod() == 'create' && $isB2B && $owner = $resource->relationships('owner')) {

            $checkOwnerRelationship($owner);
        }
        // * A user's user-setting can be changed to b2b IF he is related to an organisation
        else if ($resource->requestMethod() == 'update' && $isB2B) {

            $userSetting = $resource->record();

            $owner = $userSetting->owner;

            if ($owner && is_a($userSetting->owner()->first(), \App\User::class)) {

                $user = $userSetting->owner()->first();
                $this->passed = $user->organisation()->exists();
            }
            else if ($owner = $resource->relationships('owner')) {

                $checkOwnerRelationship($owner);
            }
        }

        $this->message = $this->makeMessage($this->passed, "A B2B user (via user-setting) must always have an organistion.");
    }
}
