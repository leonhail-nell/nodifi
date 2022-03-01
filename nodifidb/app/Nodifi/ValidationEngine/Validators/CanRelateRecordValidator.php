<?php

/*
*
* CanRelateRecordValidator
*
* Checks the relationship in the payload of the resource request and if that type is users, the it runs the user logic (permission)
* Fails validation if there is no permission for the related committed users record.
*
*/

namespace App\Nodifi\ValidationEngine\Validators;

use App\Http\Helpers\JsonApi\RequestResource;
use App\Http\Helpers\JsonApi\Resources;
use Illuminate\Support\Facades\Auth;

class CanRelateRecordValidator extends Validator {


    protected $data;
    protected $resource;
    protected $relationship;

    protected $message = '';

    // - NOT USED
    public function validate($record, $rule): bool {
        return false;
    }

    public function validateRequest($record, $validation_rule): void
    {
        $this->setData($record, $validation_rule);

        $this->passed = false;

        if (empty($this->recordRelationship)) {
            $this->passed = true;
            return;
        }

        if ($this->hasPermission($this->authUser, $this->relationshipType)) {

            $this->passed = true;
            return;
        }

        $this->message = $this->makeMessage($this->passed, "Forbidden Access. Cannot relate to this user.");
    }

    private function setData($record, $rule)
    {
        $this->authUser = Auth::user() ?? null;

        $this->resource = $rule->resource;
        $this->data = $rule->data;

        $this->related = $this->data['related'];

        $this->relationship = $this->related['relationship'];
        $this->related_resource = $this->related['type'];

        $records = $record->relationships($this->relationship);
        $this->recordRelationship = array_column($records,'0');
        $this->recordIds = array_column($records,'1');

        $this->relationshipClass = $this->getRelationshipClass(Resources::getModel($record->type()), $this->getRelationship(Resources::getModel($record->type()), $this->relationship, null));
        $this->relationshipType = $this->getRelationshipType($this->relationshipClass);

        $this->permissions = Resources::getClass('permissions');
        $this->user = Resources::getClass('users');
    }

    private function hasPermission($user, $resource)
    {
        $hasAllPermissions = $user && $user->hasPermission('read', $resource, 'all');
        $hasBasePermissions = Resources::hasBasePermissions('read', $resource);

        return $hasAllPermissions || $hasBasePermissions || $this->canRelateOwn($user, $resource) || $this->canRelateOwnGroupUsers($user, $resource);
    }

    private function canRelateOwn($user, $resource)
    {
        if ($user && $user->canRead('own', $resource)) {
            foreach ($this->recordIds as $key => $id) {
                if ($user->id != $id) {
                    return false;
                }
            }

            return true;
        }

        return false;
    }

    private function canRelateOwnGroupUsers($user, $resource)
    {
        $groups = $user->groups->pluck('id')->toArray();

        if ($groups && $user->canRead('group', $resource)) {
            foreach ($this->recordIds as $userKey => $userId) {
                $groupUser = \App\User::where('id', $userId)->first()->groups()->pluck('id')->toArray();
                if ($groupUser) {
                    foreach ($groupUser as $groupKey => $groupId) {
                        if (!in_array($groupId, $groups)) {
                            return false;
                        }
                    }
                } else {
                    return false;
                }
            }

            return true;
        }

        return false;
    }

    private function getRelationship($resource, $alias, $relationship)
    {
        $relationship = $relationship ?? str_replace('-', '', lcfirst(ucwords($alias, '-')));

        if ( !method_exists(get_class($resource), $relationship) ) {
            abort(500, "Relationship does not exist [$relationship]. Check resource schema.");
        }

        return $relationship;
    }

    private function getRelationshipClass($resource, $relationship) {
        return get_class($resource->{$relationship}()->getRelated());
    }

    private function getRelationshipType($relationshipClass) {

        $_getModelConfigByClass = function($model) use ($relationshipClass) {
            return $model['class'] == $relationshipClass;
        };

        $resource = array_keys(array_filter(config('models.tenants'), $_getModelConfigByClass));
        $resource = array_pop($resource);

        return $resource;
    }

    public function message(): string
    {
        return $this->message;
    }

}