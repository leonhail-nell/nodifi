<?php

namespace App\JsonApi\V1\Users;

use App\JsonApi\V1\BaseValidators;
use CloudCreativity\LaravelJsonApi\Rules\HasMany;
use Illuminate\Validation\Rule;

class Validators extends BaseValidators
{
    protected $resourceType = 'users';

}
