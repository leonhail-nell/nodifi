<?php

declare(strict_types=1);

namespace App\Http\Requests\Pages\Applications;

use Illuminate\Foundation\Http\FormRequest;

class LoanSpecificDetailsRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'actual_lender_id' => [
                'integer',
                'exists:App\Models\Application\Lender,id',
            ],
            'actual_lender_reference' => [
                'string',
            ],
            'actual_term_months' => [
                'integer',
            ],
            'actual_balloon' => [
                'numeric',
            ],
            'actual_customer_rate' => [
                'numeric',
            ],
            'actual_base_rate' => [
                'numeric',
            ],
            'actual_lender_fees' => [
                'numeric',
            ],
            'actual_payment_frequency' => [
                'string',
            ],
            'actual_payment_terms' => [
                'string',
            ],
            'actual_monthly_payments' => [
                'numeric',
            ],
            'actual_account_fees' => [
                'numeric',
            ],
            'actual_broker_fees' => [
                'numeric',
            ],
            'actual_bank_fees' => [
                'numeric',
            ],
            'actual_risk_fee' => [
                'numeric',
            ],
            'actual_ppsr_fee' => [
                'numeric',
            ],
            'payout_quote' => [
                'numeric',
                'nullable',
            ],
            'payout_expiry' => [
                'date_format:Y-m-d',
                'nullable',
            ],
            'actual_payout_amount' => [
                'numeric',
                'nullable',
            ],
            'actual_other_bank_fees' => [
                'numeric',
                'nullable',
            ],
            'origination_fee_financed' => [
                'boolean',
            ],
            'risk_fee_financed' => [
                'boolean',
            ],
            'ppsr_fee_financed' => [
                'boolean',
            ],
            'other_bank_fees_financed' => [
                'boolean',
            ],
            'bank_fees_financed' => [
                'boolean',
            ],
            'notes' => [
                'string',
                'nullable',
            ],
            'actual_early_payout_date' => [
                'date_format:Y-m-d',
                'nullable',
            ],
            'actual_lender_rebate' => [
                'numeric',
                'nullable',
            ],
        ];
    }
}
