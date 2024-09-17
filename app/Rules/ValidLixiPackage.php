<?php

namespace App\Rules;

use App\Nodifi\Lixi\LixiDataTransferObjectError;
use App\Nodifi\Lixi\LixiPackage;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ValidLixiPackage implements ValidationRule
{
    protected ?string $message;

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        try {
            $package = LixiPackage::make($value);

            // Calling this will either return an `\App\Nodifi\Lixi\Resources\Contracts\Applicant` instance,
            // or throw an `\Illuminate\Validation\ValidationException` exception, and bail on processing.
            $package->applicant();
        } catch (LixiDataTransferObjectError $e) {
            $fail($e->getMessage());
        }
    }
}
