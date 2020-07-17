<?php

namespace App\JsonApi\V1\Occupancies;

use App\JsonApi\V1\BaseValidators;

class Validators extends BaseValidators
{
    protected $resourceType = 'occupancies';
    protected $rules = [
        'start_date'            => 'nullable|date',
        'end_date'              => 'nullable|date',
        'residential_situation' => 'nullable|string|max:255',
        'situation'             => 'nullable|string|max:255',
    ];
}
