<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Models\Application\CreditProposalDisclosure;
use Illuminate\Auth\Access\Response;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreCreditProposalDisclosureRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): Response|bool
    {
        return $this->user()->can('create', [
            CreditProposalDisclosure::class,
            $this->application,
        ]);
    }

    public function attributes(): array
    {
        return [
            'needs_objectives' => 'immediate goals and objectives',
            'other_priorities' => 'other customer priorities',
        ];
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
                'required',
                'string',
            ],
            'why_this_lender' => [
                'required',
                'string',
            ],
            'priorities' => [
                'required',
                'string',
            ],
            'needs_objectives' => [
                'required',
                'string',
            ],
            'other_priorities' => [
                'required',
                'string',
            ],
            'client_additional_payments' => [
                'required',
                'string',
            ],
            'client_settlement' => [
                'required',
                'string',
            ],
            'client_budgeted_monthly_repayment' => [
                'required',
                'string',
            ],
            'lender_name' => [
                'string',
                'nullable',
            ],
        ];
    }
}
