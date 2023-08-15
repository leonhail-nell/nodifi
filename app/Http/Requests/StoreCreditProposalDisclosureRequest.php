<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Models\Application\CreditProposalDisclosure;
use App\Models\Application\Lender;
use Illuminate\Auth\Access\Response;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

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

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'tmd_client_fit' => [
                'required',
                'boolean',
            ],
            'tmd_client_recommendation_reason' => [
                'required_unless:tmd_client_fit,true',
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
            'lender_id' => [
                'sometimes',
                'nullable',
                Rule::exists(Lender::class, 'id'),
            ],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($this->missing('lender_id') && is_null($this->application->loan?->actual_lender_id)) {
                    $validator->errors()->add('application', 'There is no lender selected for this application.');
                }
            },
        ];
    }
}
