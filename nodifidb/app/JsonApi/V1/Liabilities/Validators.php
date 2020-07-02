<?php

namespace App\JsonApi\V1\Liabilities;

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
        'assets',
        'expenses',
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
            'amount_financed' => 'nullable|numeric',
            'amount_owing' => 'required|numeric',
            'credit_limit' => 'nullable|numeric',
            'description_other' => 'nullable|string|max:255',
            'end_date' => 'nullable|date',
            'financial_institution' => 'nullable|string|max:255',
            'interest_rate' => 'nullable|numeric',
            'liability_description' => 'required|string|max:255',
            'loan_account_number' => 'nullable|string|max:30',
            'mortgage_structure' => 'nullable|string|max:255',
            'other_institution' => 'nullable|string|max:255',
            'to_be_paid_out' => 'required|string|max:20',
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
