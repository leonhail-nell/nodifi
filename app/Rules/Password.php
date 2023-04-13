<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use Illuminate\Support\Str;

class Password implements Rule
{
    protected const TOO_SHORT = 0;

    protected const MIXED_CASE = 1;

    protected const NUMBER = 2;

    protected const SYMBOL = 3;

    protected int $error;

    protected int $length = 8;

    public function passes($attribute, $value)
    {
        if (! is_string($value)) {
            return;
        }

        // Use Str::length(), rather than just strlen, as this will handle multibyte values.
        if (Str::length($value) < $this->length) {
            $this->error = self::TOO_SHORT;

            return false;
        }

        /*
         * The following regexes are lovingly borrowed from the password validation in Laravel 8.x.
         * Once upgraded, we can remove this implementation in favour of the framework's version.
         *
         * @see https://github.com/laravel/framework/blob/8.x/src/Illuminate/Validation/Rules/Password.php#L305-L319
         */
        if (! preg_match('/(\p{Ll}+.*\p{Lu})|(\p{Lu}+.*\p{Ll})/u', $value)) {
            $this->error = self::MIXED_CASE;

            return false;
        }

        if (! preg_match('/\pN/u', $value)) {
            $this->error = self::NUMBER;

            return false;
        }

        if (! preg_match('/\p{Z}|\p{S}|\p{P}/u', $value)) {
            $this->error = self::SYMBOL;

            return false;
        }

        return true;
    }

    public function message()
    {
        if (! isset($this->error)) {
            return 'The provided password is invalid.';
        }

        $map = [
            self::TOO_SHORT => "The password must be at least {$this->length} characters.",
            self::MIXED_CASE => 'The password must contain at least one uppercase and one lowercase letter.',
            self::NUMBER => 'The password must contain at least one number.',
            self::SYMBOL => 'The password must contain at least one symbol.',
        ];

        return $map[$this->error];
    }
}
