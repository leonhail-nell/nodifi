<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Str;

class MobilePhone implements ValidationRule
{
    protected const TOO_SHORT = 0;

    protected const STARTS_WITH = 1;

    protected int $error;

    protected int $length = 10;

    /**
     * Determine if the validation rule passes.
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        //Format the value
        $value = preg_replace('/[^\d]+/', '', $value);

        // too short or too long
        if (Str::length($value) !== $this->length) {
            $fail(self::TOO_SHORT);

            return;
        }

        // starts with 04
        if (! preg_match("/^04\d{8}$/", $value)) {
            $fail(self::STARTS_WITH);

            return;
        }
    }
}
