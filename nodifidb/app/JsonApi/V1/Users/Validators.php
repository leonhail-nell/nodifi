<?php

namespace App\JsonApi\V1\Users;

use CloudCreativity\LaravelJsonApi\Contracts\Validation\ValidatorInterface;
use CloudCreativity\LaravelJsonApi\Validation\AbstractValidators;
use CloudCreativity\LaravelJsonApi\Rules\HasOne;
use CloudCreativity\LaravelJsonApi\Rules\HasMany;
use Illuminate\Validation\Rule;

class Validators extends AbstractValidators
{

    /**
     * The include paths a client is allowed to request.
     *
     * @var string[]|null
     *      the allowed paths, an empty array for none allowed, or null to allow all paths.
     */
    protected $allowedIncludePaths = [];

    /**
     * The sort field names a client is allowed send.
     *
     * @var string[]|null
     *      the allowed fields, an empty array for none allowed, or null to allow all fields.
     */
    protected $allowedSortParameters = [];

    /**
     * The filters a client is allowed send.
     *
     * @var string[]|null
     *      the allowed filters, an empty array for none allowed, or null to allow all.
     */
    protected $allowedFilteringParameters = [
        'id',
        'role_id',
        'username',
        'email',
        'email_verified_at',
        'remember_token',
        'created_at',
        'updated_at',
    ];

    /*
     *  Custom messages
     *
     * */

    protected $messages = [
        'groups.required' => 'Group resource relationship is required.'
    ];

    /**
     * Get resource validation rules.
     *
     * @param mixed|null $record
     *      the record being updated, or null if creating a resource.
     * @return mixed
     */
    protected function rules($record = null): array
    {
        $id = ($record) ? $record->id : null;

        return [
            'username' => [
                'required',
                Rule::unique('users')->ignore($id),
            ],
            'groups' => [
                'required',
                new HasMany('groups'),
            ],
        ];
    }


    /**
     * Get query parameter validation rules.
     *
     * @return array
     */
    protected function queryRules(): array
    {
        return [

        ];
    }
}
