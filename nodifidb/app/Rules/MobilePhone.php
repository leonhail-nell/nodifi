<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use Illuminate\Support\Str;

class MobilePhone implements Rule
{
    protected const TOO_SHORT = 0;

    protected const STARTS_WITH = 1;

    protected int $error;

    protected int $length = 10;

    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
    public function passes($attribute, $value)
    {
        //not a string
        if (! is_string($value)) {
            return;
        }

        //Format the value
        $value = preg_replace('/[^\d]+/', '', $value);

        // too short or too long
        if (Str::length($value) < $this->length) {
            $this->error = self::TOO_SHORT;

            return false;
        }

        // starts with 04
        if (!preg_match("/^04\d{8}$/", $value)) {
            $this->error = self::STARTS_WITH;

            return false;
        }

        return true;
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        if (! isset($this->error)) {
            return 'The provided password is invalid.';
        }

        $map = [
            self::TOO_SHORT => "The password must be at least {$this->length} characters.",
            self::STARTS_WITH => 'The mobile phone must starts with 04.',
        ];

        return $map[$this->error];
    }
}
