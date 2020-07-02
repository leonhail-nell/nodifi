<?php

namespace App\JsonApi\V1\Expenses;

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
        'application',
        'businesses',
        'people',
        'address',
        'assets',
        'liabilities',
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
            'lead_expense_type' => 'required|string|max:255',
            'expense_group' => 'required|string|max:255',
            'payment_amount' => 'nullable|numeric',
            'payment_frequency' => 'nullable|string|max:255',
            'financial_institution' => 'nullable|string|max:255',
            'other_institution' => 'nullable|string|max:255',
            'to_be_paid_out' => 'nullable|string|max:20',
            'living_food_and_clothing' => 'nullable|numeric',
            'living_transport' => 'nullable|numeric',
            'living_utilities_and_rates' => 'nullable|numeric',
            'living_lifestyle' => 'nullable|numeric',
            'living_tv_and_communications' => 'nullable|numeric',
            'living_child_care_fees' => 'nullable|numeric',
            'living_family_maintenance' => 'nullable|numeric',
            'living_insurance' => 'nullable|numeric',
            'living_education' => 'nullable|numeric',
            'living_other_living_expenses' => 'nullable|numeric',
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
