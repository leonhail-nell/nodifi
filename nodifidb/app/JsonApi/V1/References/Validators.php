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
        return [
            'person' => [
                'required',
                new HasOne('people'),
            ],
            'address' => [
                'required',
                new HasOne('addresses'),
            ],
            'business_name' => 'nullable|string|max:128',
            'email' => 'nullable|string|max:255',
            'is_business' => 'nullable|string|max:20',
            'phone' => 'required|string|max:255',
            'date' => 'nullable|date',
            'relationship' => 'nullable|string|max:255',
        ];
    }
}
