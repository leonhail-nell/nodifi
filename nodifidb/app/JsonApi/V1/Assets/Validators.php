<?php

namespace App\JsonApi\V1\Assets;

use CloudCreativity\LaravelJsonApi\Validation\AbstractValidators;

class Validators extends AbstractValidators
{

    /**
     * The include paths a client is allowed to request.
     *
     * @var string[]|null
     *      the allowed paths, an empty array for none allowed, or null to allow all paths.
     */
    protected $allowedIncludePaths = [
        'address',
        'application',
        'businesses',
        'expenses',
        'incomes',
        'liabilities',
        'people'
    ];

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
    protected $allowedFilteringParameters = [];

    /**
     * Get resource validation rules.
     *
     * @param mixed|null $record
     *      the record being updated, or null if creating a resource.
     * @return mixed
     */
    protected function rules($record = null): array
    {
        return [
            'asset_description' => 'required|string|max:255',
            'asset_value' => 'required|numeric',
            'bank_account_name' => 'nullable|string|max:255',
            'bank_account_number' => 'nullable|string|max:18',
            'bsb_number' => 'nullable|string|max:18',
            'being_refinanced' => 'nullable|string|max:20',
            'being_sold_traded' => 'nullable|string|max:20',
            'covered_by_insurance' => 'nullable|string|max:20',
            'description_other' => 'nullable|string|max:255',
            'financial_institution' => 'nullable|string|max:255',
            'make' => 'nullable|string|max:255',
            'model' => 'nullable|string|max:100',
            'other_institution' => 'nullable|string|max:255',
            'year_of_manufacture' => 'nullable|integer|digits:4',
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
            //
        ];
    }

}
