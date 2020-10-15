<?php

namespace App\JsonApi\V1\Users;

use App\JsonApi\V1\BaseValidators;
use CloudCreativity\LaravelJsonApi\Rules\HasMany;
use Illuminate\Validation\Rule;

class Validators extends BaseValidators
{
    protected $resourceType = 'users';

    protected $blacklistedFilteringParameters = [
        'password',
    ];

    // Overwrote rules becuase of Custom rules
    protected function rules($record = null): array
    {
        $id = ($record) ? $record->id : null;
		
		// we will remove this once the rule is populated/working as a strict rule in the validation_rules table
		
        return array_merge($this->rules, [
            'username' => [
                'required',
                Rule::unique('users')->ignore($id),
            ],
        ]);
    }
}
