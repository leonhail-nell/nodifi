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
            LixiPackage::make($value);
        } catch (LixiDataTransferObjectError $e) {
            $fail($e->getMessage());
        }
    }
}
