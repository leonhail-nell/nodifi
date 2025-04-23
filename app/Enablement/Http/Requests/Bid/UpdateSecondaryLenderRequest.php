<?php

declare(strict_types=1);

namespace App\Enablement\Http\Requests\Bid;

use App\Enums\LoanTerm;
use App\Models\Application\Lender;
use App\Nodifi\Enum\Values\PaymentTerm;
use App\Rules\AcceptedEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSecondaryLenderRequest extends FormRequest
{
    public function rules()
    {
        $isUnsecured = $this->application->loan->isUnsecured();

        return [
            'requiredLoanAmount' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'lender' => [
                'nullable',
                Rule::exists(Lender::class, 'id'),
            ],
            'loanTerm' => [
                'nullable',
                Rule::enum(LoanTerm::class),
            ],
            'balloon' => [
                Rule::excludeIf($isUnsecured),
                'nullable',
                'numeric',
                'min:0',
            ],
            'customerRate' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'baseRate' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'brokerage' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'paymentTerms' => [
                Rule::excludeIf($isUnsecured),
                'nullable',
                new AcceptedEnum(PaymentTerm::class),
            ],
            'monthlyRepayment' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'monthlyAccountFees' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'originationFee' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'establishmentFee' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'riskFee' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'ppsrFee' => [
                'nullable',
                'numeric',
                'min:0',
            ],
        ];
    }
}
