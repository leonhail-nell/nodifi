<?php

namespace App\Nodifi\ValidationEngine\Validators;

use App\Http\Helpers\JsonApi\RequestResource;
use App\Http\Helpers\JsonApi\Resources;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Support\Str;

// * General Strict Validations

class StrictRulesValidator extends Validator
{
    private $resource;

    // - NOT USED
    public function validate($record, $rule): bool
    {
        return false;
    }

    public function validateRequest(RequestResource $resource, $rule): void
    {
        $this->resource = $resource;

        $this->runValidations();
    }

    private function runValidations()
    {
        $this->toOneRelationships();

        // add more here
    }

    private function toOneRelationships()
    {
        $resource = Resources::getModel($this->resource->type());
        $resourceType = Resources::getClass($this->resource->type());
        $relationships = $this->resource->relationships(); // - from request payload

        foreach ($relationships as $alias => $data) {
            $relationship = $this->resource->formatRelationshipAlias($alias);

            if ($resource->$relationship instanceof \Illuminate\Database\Eloquent\Collection) {
                continue;
            }

            list($type, $id) = array_pop($data);

            $relatedRecord        = Resources::getClass($type)::find($id);
            $relatedRelationships = array_keys($relatedRecord->getRelated());

            $parentRelationship = collect(array_filter($relatedRelationships, function ($relRelationship) use ($relatedRecord, $resourceType) {
                return get_class($relatedRecord->$relRelationship()->getModel()) == $resourceType;
            }))->first();

            $_isToOne = function ($relationship) {
                return $relationship instanceof HasOne || $relationship instanceof MorphOne;
            };

            if ($_isToOne($resource->$relationship()) || $_isToOne($relatedRecord->$parentRelationship())) {
                $this->passed = is_null($relatedRecord->$parentRelationship);
            }

            if (!$this->passed) {
                $relResourceType = Resources::getClass($type, true);
                $resourceType = Str::afterLast($resourceType, "\\");
                $this->message = "Relationship Error: $relResourceType is already related to a $resourceType.";
                break;
            }
        }
    }
}


// use Illuminate\Support\Facades\Auth;

// class StrictRulesValidator extends Validator
// {
//     protected $errorMessage = 'Error in Validation';
//     protected $authUser;

//     // - NOT USED
//     public function validate($record, $rule): bool
//     {
//         return false;
//     }

//     public function validateRequest(RequestResource $resource, $rule): void
//     {
//         $this->authUser = Auth::user();

//         $validation = $rule->data['validation'];

//         if (method_exists($this, $validation)) {
//             $this->$validation($resource);
//             $this->message = $this->makeMessage($this->passed, $this->errorMessage);
//         } else {
//             abort(404, "Error in {$resource->type()} Validation. Validation [$validation] does not exist.");
//         }
//     }
// }
