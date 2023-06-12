<?php

namespace App\JsonApi\V1\Lenders;

use App\JsonApi\V1\BaseValidators;
use CloudCreativity\LaravelJsonApi\Rules\AllowedFilterParameters;

class Validators extends BaseValidators
{
    protected $resourceType = 'lenders';

    protected function allowedFilteringParameters(): AllowedFilterParameters
    {
        return tap(parent::allowedFilteringParameters())->allow('supports');
    }
}
