<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Str;
use Illuminate\Support\Stringable;

class MobilePhone implements ValidationRule
{
    public const TOO_SHORT = 'The :attribute is too short.';

    public const TOO_LONG = 'The :attribute is too long.';

    public const INVALID = 'The :attribute is not a valid mobile phone number.';

    protected int $error;

    protected int $length = 10;

    /**
     * Determine if the validation rule passes.
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $value = Str::of(preg_replace('/[^0-9]+/', '', $value))
            ->whenStartsWith('61', fn (Stringable $phone) => $phone->replaceFirst('61', '0'));

        match (true) {
            $value->length() > $this->length => $fail(self::TOO_LONG),
            $value->length() !== $this->length => $fail(self::TOO_SHORT),
            $value->toMobileNumber(replaceCountryPrefix: true)->isEmpty() => $fail(self::INVALID),
            default => null
        };
    }
}
