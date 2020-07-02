<?php

namespace App\JsonApi\V1\Loans;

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
        'references',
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
            'lead_purpose' => 'required|string|max:255',
            'lead_loan_amount' => 'required|numeric',
            'client_ideal_repayment' => 'required|numeric',
            'requested_payment_frequency' => 'required|string|max:255',
            'quoted_lender_selection' => 'nullable|string|max:100',
            'quoted_term_months' => 'nullable|integer',
            'quoted_monthly_payments' => 'nullable|numeric',
            'quoted_payment_terms' => 'nullable|string|max:50',
            'quoted_naf' => 'nullable|numeric',
            'quoted_balloon' => 'nullable|numeric',
            'quoted_base_rate' => 'nullable|integer',
            'quoted_customer_rate' => 'nullable|integer',
            'quoted_broker_commission_inc_gst' => 'nullable|numeric',
            'quoted_bank_fees' => 'nullable|numeric',
            'quoted_broker_fee' => 'nullable|numeric',
            'quoted_account_fee' => 'nullable|numeric',
            'submission_comments' => 'required|string',
            'sale_type' => 'required|string|max:255',
            'sum_purchase_price' => 'required|numeric',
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
