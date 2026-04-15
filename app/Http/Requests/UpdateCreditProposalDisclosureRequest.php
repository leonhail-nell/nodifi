<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Models\Application\CreditProposalDisclosure;
use Illuminate\Auth\Access\Response;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateCreditProposalDisclosureRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): Response|bool
    {
        return $this->user()->can('update', [
            CreditProposalDisclosure::class,
            $this->application->creditProposalDisclosure,
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'client_lender_preference' => [
                'sometimes',
                'string',
            ],
            'why_this_lender' => [
                'sometimes',
                'string',
            ],
            'priorities' => [
                'sometimes',
                'string',
            ],
            'other_priorities' => [
                'sometimes',
                'string',
            ],
            'client_additional_payments' => [
                'sometimes',
                'string',
            ],
            'client_settlement' => [
                'sometimes',
                'string',
            ],
            'needs_objectives' => [
                'sometimes',
                'string',
            ],
            'client_budgeted_monthly_repayment' => [
                'sometimes',
                'string',
            ],
            'tmd_client_fit' => [
                'nullable',
                'boolean',
            ],
            'tmd_client_recommendation_reason' => [
                'sometimes',
                'string',
            ],
            'referral_payment' => [
                'sometimes',
                'boolean',
            ],
            'referral_fee_estimate' => [
                'sometimes',
                'string',
            ],
            'referral_partner_name' => [
                'sometimes',
                'string',
            ],
            'lender_name' => [
                'nullable',
                'string',
            ],
        ];
    }
}
