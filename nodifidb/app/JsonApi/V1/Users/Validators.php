<?php

namespace App\JsonApi\V1\Users;

use App\JsonApi\V1\BaseValidators;
use CloudCreativity\LaravelJsonApi\Rules\HasMany;
use Illuminate\Validation\Rule;

class Validators extends BaseValidators
{
    protected $resourceType = 'users';

    // todo: Maybe transfer this into a validation rule data. Needs a model prefix and data in fields resource
    protected $rules = [
        'email' => 'unique:App\User'
    ];

}
