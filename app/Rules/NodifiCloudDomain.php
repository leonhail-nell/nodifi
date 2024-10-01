<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Str;

class NodifiCloudDomain implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $url = parse_url($value, PHP_URL_HOST) ?: '';

        if (! Str::is(Str::of($url)->replaceFirst(strtok($url, '.') ?: '', getCurrentTenantSubDomain() ?: ''), getNodifiCloudDomain())) {
            $fail('The :attribute is not a valid Nodifi Cloud domain for the '.getCurrentTenantSubDomain().' tenant.');
        }
    }
}
