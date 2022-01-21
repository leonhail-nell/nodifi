<?php

namespace App\Nodifi\ValidationEngine\Validators;

use App\Http\Helpers\JsonApi\RequestResource;
use App\Http\Helpers\JsonApi\Resources;
use Log;

class CommonStrictRulesValidator extends Validator
{
    private $errorMessage = 'Error in Validation';

    // - NOT USED
    public function validate($record, $rule): bool
    {
        return false;
    }

    public function validateRequest(RequestResource $resource, $rule): void
    {
        $attributes = $resource->attributes();
        $validation = $rule->data['validation'];

        if (method_exists($this, $validation)) {
            $this->$validation($attributes, $resource);
            $this->message = $this->makeMessage($this->passed, $this->errorMessage);
        } else {
            abort(404, "Error in User Validation. Validation [$validation] does not exist.");
        }
    }

    private function uniqueSlug($attributes, $resource)
    {
        if (! isset($attributes['slug'])) {
            return;
        }
        
        if ($resource->requestMethodIsUpdate()) {
            if ($resource->record()->slug === $attributes['slug']) {
                return; // ignore if payload slug value is same as the existing slug value for the targeted record (it's only replacing itself, it remains unique)
            }
        }

        $type = $resource->type();

        $slugDoesntExist = Resources::getClass("$type")::where(['slug' => $attributes['slug']])->doesntExist();

        $this->errorMessage = 'Slug is already in use.';
        $this->passed = $slugDoesntExist;
    }
}
