<?php

namespace App\JsonApi\V1\Addresses;

use App\JsonApi\V1\BaseValidators;

class Validators extends BaseValidators
{
    protected $resourceType = 'addresses';
    protected $rules = [
        'street_number' => 'nullable|string|max:40',
        'street_name'   => 'nullable|string|max:255',
        'street_type'   => 'nullable|string|max:50',
        'suburb'        => 'nullable|string|max:80',
        'state'         => 'nullable|string|max:255',
        'postcode'      => 'nullable|string|max:20',
        'country'       => 'nullable|string|max:255',
    ];
}
