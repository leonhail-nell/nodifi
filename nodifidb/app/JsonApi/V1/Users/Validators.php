<?php

namespace App\JsonApi\V1\Users;

use App\JsonApi\V1\BaseValidators;
use CloudCreativity\LaravelJsonApi\Rules\HasMany;
use Illuminate\Validation\Rule;

class Validators extends BaseValidators
{
    protected $resourceType = 'users';

    /*
     *  Custom messages
     *
     * */
	 
	
/*
	// old code
	
    protected $messages = [
        'groups.required' => 'Group resource relationship is required.'
    ];

    protected $blacklistedFilteringParameters = [
        'password',
    ];

    // Overwrote rules becuase of Custom rules
    protected function rules($record = null): array
    {
        $id = ($record) ? $record->id : null;

        return array_merge($this->rules, [
            'username' => [
                'required',
                Rule::unique('users')->ignore($id),
            ],
            'groups' => [
                'required',
                new HasMany('groups'),
            ],
        ]);
    }
*/

}
