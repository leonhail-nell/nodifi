<?php

namespace App\Nodifi\ValidationEngine\Validators;

use App\Http\Helpers\JsonApi\RequestResource;
use App\Http\Helpers\JsonApi\Resources;

class UserSettingStrictRulesValidator extends Validator
{
    private $errorMessage = 'Error in Validation';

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
            $this->message = $this->makeMessage($this->passed, $this->errorMessage);
        }
        else {
            abort(404, "Error in User-Setting Validation. Validation [$validation] does not exist.");
        }
    }

    // ! Commented code below no longer applies as of FLEX1-6441

    // private function getOwnerAndB2b($attributes, $resource) {

    //     $getOwnerFromRequest = function($resource) {

    //         $owner = $resource->relationships('owner');

    //         if (empty($owner)) return null;

    //         list($type, $id) = collect($owner)->first();

    //         return Resources::getClass($type)::find($id);
    //     };

    //     switch ($resource->requestMethod()) {

    //         case 'create':
    //             $b2b   = $attributes['b2b'] ?? null;
    //             $owner = $getOwnerFromRequest($resource);
    //             break;

    //         case 'update':
    //             $userSetting = $resource->record();
    //             $b2b         = $attributes['b2b'] ?? $userSetting->b2b;
    //             $owner       = $getOwnerFromRequest($resource) ?? $userSetting->owner;
    //             break;
    //     }

    //     return [ $owner, $b2b ];
    // }

    // protected function b2bUserMustHaveOrg($attributes, $resource) {

    //     list($owner, $b2b) = $this->getOwnerAndB2b($attributes, $resource);

    //     if ( $owner && is_a($owner, \App\User::class) && $b2b === 1 ) {

    //         $this->errorMessage = "A B2B user must belong to an organisation.";

    //         $this->passed = $owner->organisation()->exists();
    //     }
    // }

    // protected function b2cUserShouldNotHaveOrgAndGroups($attributes, $resource) {

    //     list($owner, $b2b) = $this->getOwnerAndB2b($attributes, $resource);

    //     if ( $owner && is_a($owner, \App\User::class) && $b2b === 0 ) {

    //         if ($owner->organisation()->exists()) {
    //             $this->errorMessage = "A B2C user should not belong to an organisation.";
    //         }
    //         else if ($owner->groups()->exists()) {
    //             $this->errorMessage = "A B2C user should not belong to any groups.";
    //         }

    //         $this->passed = $owner->organisation()->doesntExist() && $owner->groups()->doesntExist();
    //     }
    // }
}
