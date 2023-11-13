<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Models\Application\CreditProposalDisclosure;
use Illuminate\Auth\Access\Response;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class GenerateCreditProposalDisclosureRequest extends FormRequest
{
    public function authorize(): Response|bool
    {
        if ($this->user()->cannot('update', [
            CreditProposalDisclosure::class,
            $this->application->creditProposalDisclosure,
        ])) {
            return Response::deny();
        }

        if (! $this->application->creditProposalDisclosure) {
            return Response::denyAsNotFound();
        }

        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'tmd_client_fit' => [
                'nullable',
                'boolean',
            ],
            'tmd_client_recommendation_reason' => [
                'required_unless:tmd_client_fit,true',
            ],
            'tmd_client_recommendation_reason_other' => [
                'required_if:tmd_client_recommendation_reason,Other',
            ],
            'referral_payment' => [
                'required',
                'boolean',
            ],
            'referral_partner_name' => [
                'required_if:referral_payment,true',
            ],
            'referral_fee_estimate' => [
                'required_if:referral_payment,true',
                'numeric',
                'min:0',
            ],
        ];
    }

    public function after(): array
    {
        return [
            fn (Validator $validator) => $validator->errors()->addIf(
                is_null($this->application->loan?->actual_lender_id),
                'application',
                'There is no lender selected for this application.'
            ),
        ];
    }
}
