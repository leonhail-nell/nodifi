<?php

namespace App\JsonApi\V1\Locations;

use App\JsonApi\V1\BaseValidators;

class Validators extends BaseValidators
{
    protected $resourceType = 'locations';
    protected $rules = [
        'name' => 'required|string|max:255',
        'postcode' => 'nullable|integer|digits_between:4,5',
        'locality' => 'nullable|string|max:255',
        'state-abr' => 'nullable|string|max:255',
        'country' => 'nullable|string|max:255',
    ];
}
