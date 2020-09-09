<?php

namespace App\Nodifi\ValidationEngine\Validators;

use App\Nodifi\ValidationEngine\ValidatorInterface;
use Illuminate\Support\Facades\Log;
use App\Models\Application\Validation;
use Illuminate\Support\Facades\Config;

/**
 * This validator will be used when the validation engine
 * looks for a validator that does not exist.
 */
class NotImplementedValidator extends Validator implements ValidatorInterface
{
    public function validate($resource, $validation_rule): bool
    {
        return false;
    }

    public function message(): string
    {
        return 'This validation rule has not been implemented.';
    }
}
