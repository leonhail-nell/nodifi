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

        $userPreference =  Resources::getClass('user-preferences')::find($resource->id());
        $data = $resource->relationships();

        list($type, $groupId) = array_pad(collect($data['active-group'])->first(), 2, null);

        $group = $groupId ? Resources::getClass('groups')::find($groupId) : $userPreference->activeGroup ?? null;

        if (is_null($group)) return;

        list($type, $userId) = array_pad(collect($data['user'])->first(), 2, null);

        $user = $userId ? Resources::getClass('users')::find($userId) : $userPreference->user ?? null;

        if (is_null($user)) return;

        $this->errorMessage = 'Forbidden Access. Group is not part of your organisation.';
        $this->passed = $user->organisation()->exists() && $user->organisation()->whereHas('groups', function($query) use ($groupId) {
            $query->where('id', $groupId);
        })->exists();
    }
}
