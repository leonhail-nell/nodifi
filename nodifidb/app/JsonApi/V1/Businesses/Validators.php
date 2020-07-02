<?php

namespace App\JsonApi\V1\Businesses;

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
        'addresses',
        'application',
        'assets',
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
            'business_legal_name' => 'required|string|max:255',
            'abn_number' => 'nullable|string|max:30',
            'acn_number' => 'nullable|string|max:30',
            'business_phone_number' => 'nullable|string|max:255',
            'registered_business_name' => 'nullable|string|max:255',
            'nature_of_business' => 'required|string|max:80',
            'date_registered_abn' => 'nullable|date',
            'date_registered_gst' => 'nullable|date',
            'gst_registered' => 'nullable|string|max:20',
            'deposit_available' => 'nullable|string|max:20',
            'last_tax_return_available' => 'nullable|string|max:20',
            'cash_flow_forecast_available' => 'nullable|string|max:20',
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
