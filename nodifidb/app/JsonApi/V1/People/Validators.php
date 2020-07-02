<?php

namespace App\JsonApi\V1\People;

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
        'addresses',
        'incomes',
        'assets',
        'liabilities',
        'occupancies',
        'references'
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
            'first_name' => 'required|string|max:40',
            'last_name' => 'required|string|max:40',
            'date_of_birth' => 'required|date',
            'marital_status' => 'required|string|max:255',
            'number_of_dependants' => 'required|integer|max:100',
            'age_of_dependants' => 'nullable|string|max:255',
            'mobile_phone' => 'required|string|max:255',
            'other_phone' => 'nullable|string|max:255',
            'email' => 'required|string|max:255',
            'primary_country_of_citizenship' => 'required|string|max:255',
            'secondary_country_of_citizenship' => 'nullable|string|max:255',
            'visa_expiry_date' => 'nullable|date',
            'previous_bankrupt' => 'required|string|max:20',
            'bankruptcy_status' => 'nullable|string|max:255',
            'bankruptcy_declared_date' => 'nullable|date',
            'bankruptcy_discharge_date' => 'nullable|date',
            'medicare_number' => 'required|string|max:20',
            'drivers_licence_number' => 'required|string|max:20',
            'drivers_licence_state' => 'required|string|max:255',
            'drivers_licence_card_number' => 'nullable|string|max:255',
            'drivers_licence_expiry' => 'nullable|date',
            'passport_number' => 'nullable|string|max:100',
            'passport_expiry' => 'nullable|date',
            'gender' => 'required|integer',
            'credit_status' => 'required|string|max:255',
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
