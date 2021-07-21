<?php

namespace App\Nodifi\ValidationEngine\Validators;

use App\Http\Helpers\JsonApi\RequestResource;
use App\Http\Helpers\JsonApi\Resources;

/**
 * This validator checks if resource has a particular related record based on the the resource, min and max constraints
 *
 * Examples of this validator's usage can be found in the `ValidationRulesSeeder` on the record level validations.
 */

class UserStrictRulesValidator extends Validator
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
            abort(404, "Error in User Validation. Validation [$validation] does not exist.");
        }
    }

    private function uniqueActiveEmail($attributes) {

        if ( !isset($attributes['email']) ) return;

        $activeEmailDoesntExist = Resources::getClass('users')::where([ 'email' => $attributes['email'], 'active' => 1 ])->doesntExist();

        $this->passed = $activeEmailDoesntExist;

        $this->message = $this->makeMessage($this->passed, "Email is already in use.");
    }

    private function uniqueUsername($attributes) {

        if ( !isset($attributes['username']) ) return;

        $usernameDoesntExist = Resources::getClass('users')::where('username', $attributes['username'])->doesntExist();

        $this->passed = $usernameDoesntExist;

        $this->message = $this->makeMessage($this->passed, "Username is already in use.");
    }

    private function passwordIsRequired($attributes, $resource) {

        if ($resource->requestMethod() == 'create') {
            $this->passed = isset($attributes['password']) && !empty($attributes['password']);
        }
        else if ($resource->requestMethod() == 'update' && array_key_exists('password', $attributes)) {
            $this->passed = !empty($attributes['password']);
        }

        $this->message = $this->makeMessage($this->passed, "Password is required and must not be empty.");
    }

    public function orgIsRequiredIfB2B($attributes, $resource) {

        $userSetting = $resource->relationships('user-setting');

        if ($userSetting) {

            list($type, $id) = collect($userSetting)->first();

            $userSetting = Resources::getClass($type)::find($id);
            $isB2B = $userSetting->b2b === 1;

            $isRelatingToOrg = !empty($resource->relationships('organisation'));

            if ($resource->requestMethod() == 'create' && $isB2B) {
                $this->passed = $isRelatingToOrg;
            }
            else if ($resource->requestMethod() == 'update' && $isB2B) {

                $user = $resource->record();
                $this->passed = $user->organisation()->exists() || $isRelatingToOrg;
            }
        }

        $this->message = $this->makeMessage($this->passed, "A B2B user (via user-setting) must always have an organistion.");
    }
}
