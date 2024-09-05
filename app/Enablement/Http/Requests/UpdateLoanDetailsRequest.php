<?php

declare(strict_types=1);

namespace App\Enablement\Http\Requests;

use App\Enums\LoanTerm;
use App\Models\Application\Lender;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\PaymentTerm;
use App\Nodifi\Enum\Values\SaleType;
use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use App\Rules\AcceptedEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateLoanDetailsRequest extends FormRequest implements HasOpenApiSchema
{
    use ResolvesOpenApiSchema;

    public function rules()
    {
        $isSecured = $this->application->loan->isSecured();

        return [
            'lender' => [
                'required',
                Rule::exists(Lender::class, 'id'),
            ],
            'loanReference' => [
                'required',
                'string',
                'max:255',
            ],
            'loanTerm' => [
                'required',
                Rule::enum(LoanTerm::class),
            ],
            'balloon' => [
                Rule::requiredIf($isSecured),
                'numeric',
                'min:0',
            ],
            'loanRate' => [
                'required',
                'numeric',
                'min:0',
            ],
            'baseRate' => [
                'required',
                'numeric',
                'min:0',
            ],
            'brokerage' => [
                'required',
                'numeric',
                'min:0',
            ],
            'paymentFrequency' => [
                'required',
                new AcceptedEnum(Frequency::class),
            ],
            'paymentTerms' => [
                Rule::requiredIf($isSecured),
                new AcceptedEnum(PaymentTerm::class),
            ],
            'monthlyRepayment' => [
                'required',
                'numeric',
                'min:0',
            ],
            'monthlyAccountFees' => [
                'required',
                'numeric',
                'min:0',
            ],
            'saleType' => [
                Rule::requiredIf($isSecured),
                new AcceptedEnum(SaleType::class),
            ],
            'originationFee' => [
                'required',
                'numeric',
                'min:0',
            ],
            'originationFeeFinanced' => [
                'boolean',
            ],
            'lenderRebate' => [
                'required',
                'numeric',
                'min:0',
            ],
            'establishmentFee' => [
                'required',
                'numeric',
                'min:0',
            ],
            'establishmentFeeFinanced' => [
                'required',
                'boolean',
            ],
            'riskFee' => [
                'required',
                'numeric',
                'min:0',
            ],
            'riskFeeFinanced' => [
                'required',
                'boolean',
            ],
            'ppsrFee' => [
                'required',
                'numeric',
                'min:0',
            ],
            'ppsrFeeFinanced' => [
                'required',
                'boolean',
            ],
            'otherBankFees' => [
                'required',
                'numeric',
                'min:0',
            ],
            'otherBankFeesFinanced' => [
                'required',
                'boolean',
            ],
            'payoutQuote' => [
                'required',
                'numeric',
                'min:0',
            ],
            'payoutQuoteExpiry' => [
                'required',
                'date',
            ],
            'actualPayoutAmount' => [
                'required',
                'numeric',
                'min:0',
            ],
            'lenderNotes' => [
                'required',
                'string',
                'max:255',
            ],
        ];
    }
}
