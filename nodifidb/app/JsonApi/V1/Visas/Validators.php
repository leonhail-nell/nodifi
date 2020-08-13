<?php

namespace App\JsonApi\V1\Visas;

use App\JsonApi\V1\BaseValidators;

class Validators extends BaseValidators
{
    protected $resourceType = 'visas';
    protected $rules = [
        'subclass'         => 'nullable|string|max:80',
        'name'             => 'nullable|string|max:255',
        'home-affairs-url' => 'nullable|string|max:255',
    ];
}
