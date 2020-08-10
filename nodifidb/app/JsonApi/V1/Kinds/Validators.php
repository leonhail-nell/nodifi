<?php

namespace App\JsonApi\V1\Kinds;

use App\JsonApi\V1\BaseValidators;

class Validators extends BaseValidators
{
    protected $resourceType = 'kinds';
    protected $rules = [
        'name' => 'required|string|max:255',
    ];
}
