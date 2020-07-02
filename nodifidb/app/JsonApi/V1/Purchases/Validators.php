<?php

namespace App\JsonApi\V1\Purchases;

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
            'purchase_price' => 'nullable|numeric',
            'cash_deposit' => 'nullable|numeric',
            'trade_in_amount' => 'nullable|numeric',
            'trade_in_description' => 'nullable|string|max:255',
            'payout_amount' => 'nullable|numeric',
            'payout_to' => 'nullable|string|max:10',
            'required_loan_amount' => 'nullable|numeric',
            'desription' => 'nullable|string|max:255',
            'condition' => 'nullable|string|max:255',
            'year_of_manufacture' => 'nullable|integer',
            'make' => 'nullable|string|max:255',
            'model' => 'nullable|string|max:255',
            'variant' => 'nullable|string|max:128',
            'vin' => 'nullable|string|max:17',
            'hin' => 'nullable|string|max:14',
            'serial_number' => 'nullable|string|max:50',
            'engine_number' => 'nullable|string|max:50',
            'registration_number' => 'nullable|string|max:20',
            'registration_state' => 'nullable|string|max:255',
            'nvic' => 'nullable|string|max:20',
            'transmission' => 'nullable|string|max:15',
            'fuel_type' => 'nullable|string|max:100',
            'body_type' => 'nullable|string|max:30',
            'colour' => 'nullable|string|max:10',
            'odometer' => 'nullable|integer',
            'hours' => 'nullable|integer',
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
