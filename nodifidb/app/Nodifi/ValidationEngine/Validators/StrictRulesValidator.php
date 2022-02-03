<?php

namespace App\Nodifi\ValidationEngine\Validators;

use App\Http\Helpers\JsonApi\RequestResource;
use App\Http\Helpers\JsonApi\Resources;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Log;

// * General Strict Validations

class StrictRulesValidator extends Validator
{
    protected $errorMessage = 'Error in Validation';
    protected $authUser;
    private $resource;

    // - NOT USED
    public function validate($record, $rule): bool
    {
        return false;
    }

    public function validateRequest(RequestResource $resource, $rule): void
    {
        Log::debug('StrictRulesValidator - validateRequest');

        $this->resource = $resource;

        $this->runValidations();

        $this->authUser = Auth::user();

        if ($rule->data != null) {
            $validation = $rule->data['validation'];

            if (method_exists($this, $validation)) {
                $this->$validation($resource);
                $this->message = $this->makeMessage($this->passed, $this->errorMessage);
            } else {
                abort(404, "Error in {$resource->type()} Validation. Validation [$validation] does not exist.");
            }
        }
    }

    private function runValidations()
    {
        $this->toOneRelationships();

        // add more here
    }

    private function toOneRelationships()
    {
        /**
         * When relating a one-to-one relationship, check that the requested record to be related isn't already related to another record's one-to-one relationship, as this would inadvertenly result in breaking the relationship with the existing record
         * If the intent IS to break the relationship with the existing record and instead related the related record to this record, then the user must first request to remove the relationship with the other record, which will then 'free' the related record to be related to another record (e.g. this record)
         */

        $resource = Resources::getModel($this->resource->type());
        $resourceType = Resources::getClass($this->resource->type());
        $relationships = $this->resource->relationships(); // - from request payload

        foreach ($relationships as $alias => $data) {
            $relationship = $this->resource->formatRelationshipAlias($alias);

            // Log::debug("Check relationships", [$relationship, ($resource)->getRelated()]);

            if (!array_key_exists($relationship, ($resource)->getRelated())) {
                Log::debug(
                    "Warning: Invalid relationship found in request payload. Relationship will be ignored.",
                    [
                        "relationship" => $this->resource->type().".".$alias,
                        "oauth_clients.id" => getMiddlewareData('AuthToken', 'auth.client')
                    ]
                );
                continue;
            }

            if ($resource->$relationship instanceof \Illuminate\Database\Eloquent\Collection) {
                continue;
            }

            list($type, $id) = array_pop($data);

            $relatedRecord        = Resources::getClass($type)::find($id);
            $relatedRelationships = array_keys($relatedRecord->getRelated());

            // Log::debug("relationship", [$relationship]);
            // Log::debug("relationships", [$this->resource->relationships()]);

            $parentRelationship = collect(array_filter($relatedRelationships, function ($relRelationship) use ($relatedRecord, $resourceType) {
                return get_class($relatedRecord->$relRelationship()->getModel()) == $resourceType;
            }))->first();

            $_isToOne = function ($relationship) {
                return $relationship instanceof HasOne || $relationship instanceof MorphOne;
            };

            if ($_isToOne($resource->$relationship()) || $_isToOne($relatedRecord->$parentRelationship())) {
                // Log::debug('payload', [$type, $id]);
                // Log::debug('existing record', [$this->resource->record()]);
                // Log::debug('existing record {related}', [$this->resource->record()->$relationship]);

                $requestMatchesExistingState = false;

                if ($this->resource->requestMethodIsUpdate()) {
                    if (!is_null($this->resource->record())) {
                        if ($this->resource->record()->$relationship->id == $id) {
                            // payload is attempting to relate the record that is already related for this relationship - allow this
                            $requestMatchesExistingState = true;
                        }
                    }
                }

                if (!$requestMatchesExistingState) {
                    Log::debug("check");
                    $this->passed = is_null($relatedRecord->$parentRelationship);
                }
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
