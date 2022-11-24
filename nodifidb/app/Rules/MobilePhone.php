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
        //Format the value
        $value = preg_replace('/[^\d]+/', '', $value);

        // too short or too long
        if (Str::length($value) !== $this->length) {
            $this->error = self::TOO_SHORT;

            return false;
        }

        // starts with 04
        if (! preg_match("/^04\d{8}$/", $value)) {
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
        return [
            self::TOO_SHORT => "The :attribute must be {$this->length} characters.",
            self::STARTS_WITH => 'The :attribute must start with 04.',
        ][$this->error] ?? 'The provided :attribute is invalid.';
    }
}
