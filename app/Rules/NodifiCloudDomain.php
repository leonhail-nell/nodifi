<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Str;

class NodifiCloudDomain implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! Str::is(parse_url($value, PHP_URL_HOST), getNodifiCloudDomain())) {
            $fail('The :attribute is not a valid Nodifi Cloud domain for the '.getCurrentTenantSubDomain().' tenant.');
        }
    }
}
