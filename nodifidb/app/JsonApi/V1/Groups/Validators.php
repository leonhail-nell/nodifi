<?php

namespace App\JsonApi\V1\Groups;

use App\JsonApi\V1\BaseValidators;
use Illuminate\Validation\Rule;

class Validators extends BaseValidators
{
    protected $resourceType = 'groups';

/*
	// old code
	
    // overwrote rules function of Validator for custom rule
    protected function rules($record = null): array
    {
        $id = ($record) ? $record->id : null;

        return array_merge($this->rules, [
            'slug' => [
                'required',
                Rule::unique('groups')->ignore($id),
            ],
            'name' => [
                'required',
                Rule::unique('groups')->ignore($id),
            ]
        ]);
    }
*/
}
