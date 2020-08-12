<?php

namespace App\JsonApi\V1\References;

use App\JsonApi\V1\BaseValidators;
use CloudCreativity\LaravelJsonApi\Rules\HasOne;

class Validators extends BaseValidators
{
    protected $resourceType = 'references';

    // overwrote rules because of custom rules
    protected function rules($record = null): array
    {
        return array_merge($this->rules, [
            'person' => [
                'required',
                new HasOne('people'),
            ],
            'address' => [
                'required',
                new HasOne('addresses'),
            ],
        ]);
    }
}
