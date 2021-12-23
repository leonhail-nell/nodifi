<?php

namespace App\Nodifi\ValidationEngine\Validators;

use App\Http\Helpers\JsonApi\RequestResource;
use Illuminate\Support\Facades\Auth;

class StrictRulesValidator extends Validator
{
    protected $errorMessage = 'Error in Validation';
    protected $authUser;

    // - NOT USED
    public function validate($record, $rule): bool {
       return false;
    }

    public function validateRequest(RequestResource $resource, $rule): void
    {
        $this->authUser = Auth::user();

        $validation = $rule->data['validation'];

        if (method_exists($this, $validation)) {

            $this->$validation($resource);
            $this->message = $this->makeMessage($this->passed, $this->errorMessage);
        }
        else {
            abort(404, "Error in {$resource->type()} Validation. Validation [$validation] does not exist.");
        }
    }
}
