<?php

namespace App\JsonApi\V1\References;

use App\JsonApi\V1\BaseValidators;
use CloudCreativity\LaravelJsonApi\Rules\HasOne;

class Validators extends BaseValidators
{
    protected $resourceType = 'references';
}
