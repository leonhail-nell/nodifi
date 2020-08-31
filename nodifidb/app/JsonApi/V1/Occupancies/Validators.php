<?php

namespace App\JsonApi\V1\Occupancies;

use App\JsonApi\V1\BaseValidators;

class Validators extends BaseValidators
{
    protected $resourceType = 'occupancies';
    protected $rules = [
        'start-date'            	=> 'nullable|date',
        'end-date'              	=> 'nullable|date',
        'residential-situation' 	=> 'nullable|string|max:255',
        'occupancy-situation'   	=> 'nullable|string|max:255',
        'estimated-term-in-months'  => 'nullable|integer'
    ];
}
