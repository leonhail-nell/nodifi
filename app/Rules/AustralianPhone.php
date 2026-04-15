<?php

declare(strict_types=1);

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Str;
use Illuminate\Translation\PotentiallyTranslatedString;

class AustralianPhone implements ValidationRule
{
    public const INVALID = 'The :attribute is not a valid Australian phone number.';

    public const TOO_LONG = 'The :attribute is too long for an Australian phone number.';

    public const TOO_SHORT = 'The :attribute is too short for an Australian phone number.';

    /**
     * Run the validation rule.
     *
     * @param  Closure(string): PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (is_null($value)) {
            return;
        }

        $value = Str::of($value ?: '')->toPhoneNumber();

        if ($value->length() > 10) {
            $fail(static::TOO_LONG);
        }

        if ($value->length() < 6) {
            $fail(static::TOO_SHORT);
        }

        if ($value->toAustralianPhoneNumber(disallowMobile: false)->isEmpty()) {
            $fail(static::INVALID);
        }
    }
}
