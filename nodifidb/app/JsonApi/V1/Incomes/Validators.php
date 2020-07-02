<?php

namespace App\JsonApi\V1\Incomes;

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
            'lead_employment_type' => 'nullable|string|max:255',
            'lead_income_type' => 'nullable|string|max:255',
            'abn' => 'nullable|string|max:30',
            'additional_notes' => 'nullable|string',
            'benefit_amount' => 'nullable|numeric',
            'bonus_monthly_net' => 'nullable|numeric',
            'business_name' => 'nullable|string|max:128',
            'commission_monthly_net' => 'nullable|numeric',
            'contact_person_direct_mobile' => 'nullable|string|max:255',
            'depreciation' => 'nullable|numeric',
            'employer_name' => 'nullable|string|max:128',
            'employment_contact_person' => 'nullable|string|max:128',
            'employment_job_status' => 'nullable|string|max:255',
            'employment_on_probation' => 'nullable|string|max:20',
            'gross_annual_income' => 'nullable|numeric',
            'income_additional_comments' => 'nullable|string|max:255',
            'income_period' => 'nullable|string|max:255',
            'investment_income' => 'nullable|numeric',
            'job_title' => 'nullable|string|max:120',
            'lead_employment_situation' => 'nullable|string|max:255',
            'nature_of_business' => 'nullable|string|max:128',
            'net_income' => 'nullable|numeric',
            'net_monthly_amount' => 'nullable|numeric',
            'net_standard_pay' => 'nullable|numeric',
            'no_income_reason' => 'nullable|string|max:255',
            'other_benefit_description' => 'nullable|string|max:255',
            'overtime_pay_onthly_net' => 'nullable|numeric',
            'profit_before_tax_annual' => 'nullable|numeric',
            'reporting_period' => 'nullable|string|max:255',
            'revenue' => 'nullable|numeric',
            'same_industry' => 'nullable|string|max:20',
            'self_employed_date_registered_abn' => 'nullable|date',
            'self_employed_date_registered_gst' => 'nullable|date',
            'self_employed_gst_registered' => 'nullable|string|max:255',
            'work_allowance_net_monthly' => 'nullable|numeric',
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
