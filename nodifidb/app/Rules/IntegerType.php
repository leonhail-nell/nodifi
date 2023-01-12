<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class IntegerType implements Rule
{
    public function passes($attribute, $value)
    {
        return intval($value) === $value;
    }

    public function message()
    {
        return ':attribute must be an integer.';
    }
}
