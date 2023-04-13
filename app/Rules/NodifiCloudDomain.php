<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use Illuminate\Support\Str;

class NodifiCloudDomain implements Rule
{
    public function passes($attribute, $value)
    {
        return Str::is(parse_url($value, PHP_URL_HOST), getNodifiCloudDomain());
    }

    public function message()
    {
        return 'The :attribute is not a valid Nodifi Cloud domain for the '.getCurrentTenantSubDomain().' tenant.';
    }
}
