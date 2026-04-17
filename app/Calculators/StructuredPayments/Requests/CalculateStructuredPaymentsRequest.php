<?php

declare(strict_types=1);

namespace App\Calculators\StructuredPayments\Requests;

use App\Calculators\StructuredPayments\Enums\PaymentFrequency;
use App\Enums\Applications\ProductType;
use App\Enums\FinancialMethod;
use App\Enums\RepaymentType;
use App\Models\Application\Lender;
use App\Nodifi\Enum\Values\PaymentTerm;
use App\Rules\AcceptedEnum;
use Brick\Math\BigDecimal;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class CalculateStructuredPaymentsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'name' => [
                'nullable',
                'string',
            ],
            'type' => [
                'required',
                Rule::enum(ProductType::class),
            ],
            'estimatedSettlementDate' => [
                'required',
                'date',
            ],
            'purchaseAmountExGst' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'isGstExempt' => [
                'boolean',
            ],
            'purchaseAmount' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'cashDeposit' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'tradeInAmount' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'payoutAmount' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'financedPolicies' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'isCarLoan' => [
                'boolean',
            ],
            'lctApplies' => [
                'boolean',
            ],
            'fuelEfficient' => [
                'boolean',
            ],
            'gstFreeAmount' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'paymentTerms' => [
                'required',
                new AcceptedEnum(PaymentTerm::class),
            ],
            'loanReason' => [
                'nullable',
                'string',
            ],
            'term' => [
                'required',
                'numeric',
                'min:1',
            ],
            'paymentFrequency' => [
                'required',
                Rule::enum(PaymentFrequency::class),
            ],
            'wholesaleRate' => [
                'required',
                'numeric',
                'min:0',
            ],
            'balloon:method,amount,percentage' => [
                'array',
            ],
            'balloon.method' => [
                Rule::enum(FinancialMethod::class),
            ],
            'balloon.amount' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'balloon.percentage' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'originationFee' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'originationFeeFinanced' => [
                'nullable',
                'boolean',
            ],
            'lenderRebate' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'establishmentFee' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'establishmentFeeFinanced' => [
                'nullable',
                'boolean',
            ],
            'riskFee' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'riskFeeFinanced' => [
                'nullable',
                'boolean',
            ],
            'ppsrFee' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'ppsrFeeFinanced' => [
                'nullable',
                'boolean',
            ],
            'otherBankFees' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'otherBankFeesFinanced' => [
                'nullable',
                'boolean',
            ],
            'monthlyFee' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'brokerage' => [
                'required',
                'array:method,amount,percentage',
            ],
            'brokerage.method' => [
                Rule::enum(FinancialMethod::class),
            ],
            'brokerage.amount' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'brokerage.percentage' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'itcApplies' => [
                'boolean',
            ],
            'regularRepaymentAdjustment' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'lender' => [
                'nullable',
                Rule::exists(Lender::class, 'slug'),
            ],
            'structuredPayments' => [
                'nullable',
                'array',
            ],
            'repaymentType' => [
                'nullable',
                Rule::enum(RepaymentType::class),
            ],
            'gstOnProperty' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'stampDuty' => [
                'nullable',
                'numeric',
                'min:0',
            ],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($this->balloonExceedsPurchase()) {
                    $validator->errors()->add(
                        'balloon.amount',
                        'Net balloon must be less than the amount required.',
                    );
                }
            },
            function (Validator $validator) {
                if ($this->brokerageExceedsPurchase()) {
                    $validator->errors()->add(
                        'brokerage.amount',
                        'Net brokerage must be less than the amount required.',
                    );
                }
            },
        ];
    }

    private function balloonExceedsPurchase(): bool
    {
        if ($this->enum('balloon.method', FinancialMethod::class) !== FinancialMethod::Dollar) {
            return false;
        }

        if (! in_array($this->enum('type', ProductType::class), [
            ProductType::ChattelMortgageSSA,
            ProductType::ConsumerLoan,
            ProductType::PersonalLoan,
            ProductType::LeaseNovatedLease,
            ProductType::RentalOperatingLease,
        ])) {
            return false;
        }

        return BigDecimal::of($this->float('balloon.amount'))->isGreaterThan(
            BigDecimal::of($this->float('purchaseAmount'))
                ->minus($this->float('cashDeposit'))
                ->minus($this->float('tradeInAmount'))
                ->plus($this->float('payoutAmount'))
                ->plus($this->float('financedPolicies'))
        );
    }

    private function brokerageExceedsPurchase(): bool
    {
        if ($this->enum('balloon.method', FinancialMethod::class) !== FinancialMethod::Dollar) {
            return false;
        }

        if (! in_array($this->enum('type', ProductType::class), [
            ProductType::ChattelMortgageSSA,
            ProductType::LeaseNovatedLease,
            ProductType::RentalOperatingLease,
        ])) {
            return false;
        }

        return BigDecimal::of($this->float('brokerage.amount'))->isGreaterThan(
            BigDecimal::of($this->float('purchaseAmount'))
                ->minus($this->float('cashDeposit'))
                ->minus($this->float('tradeInAmount'))
                ->plus($this->float('payoutAmount'))
                ->plus($this->float('financedPolicies'))
        );
    }
}
