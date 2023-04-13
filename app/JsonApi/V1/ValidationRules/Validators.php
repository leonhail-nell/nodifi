<?php

namespace App\JsonApi\V1\ValidationRules;

use App\JsonApi\V1\BaseValidators;

class Validators extends BaseValidators
{
    protected $resourceType = 'validation-rules';

    protected $blacklistedSortingParameters = [
        'data',
    ];

    protected $blacklistedFilteringParameters = [
        'data',
    ];
}
