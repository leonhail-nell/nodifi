<?php

declare(strict_types=1);

namespace App\Enablement\Http\Requests;

use App\Enablement\Enums\BrokerageMethod;
use App\Enums\Applications\ProductType;
use App\Enums\FinancialMethod;
use App\Enums\RepaymentType;
use App\Models\Application\Lender;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\PaymentTerm;
use App\Nodifi\Enum\Values\PersonalLoanReason;
use App\Nodifi\Enum\Values\SaleType;
use App\Rules\AcceptedEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateLoanDetailsRequest extends FormRequest
{
    public function rules()
    {
        $isUnsecured = $this->application->loan->isUnsecured();
        $isNotPersonalLoan = ! ($this->application->loan->isConsumer() && $isUnsecured);
        $productType = ProductType::tryFrom($this->string('productType')->toString());

        return [
            'productType' => [
                'required',
                Rule::in(ProductType::validForApplication($this->application)),
            ],
            'requiredLoanAmount' => [
                'nullable',
                'numeric',
                Rule::excludeIf(! $isUnsecured),
            ],
            'lender' => [
                'nullable',
                Rule::exists(Lender::class, 'id'),
            ],
            'otherLenderName' => [
                'nullable',
                'string',
                'max:255',
            ],
            'loanReference' => [
                'nullable',
                'string',
                'max:255',
            ],
            'balloon' => [
                'nullable',
                'array:method,amount,percentage',
            ],
            'balloon.method' => [
                'nullable',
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
            'brokerage' => [
                'required',
                'array',
            ],
            'brokerage.method' => [
                'required',
                Rule::enum(BrokerageMethod::class),
            ],
            'brokerage.amountIncGst' => [
                'present_if:brokerage.method,'.BrokerageMethod::IncGstDollar->value,
                'nullable',
                'numeric',
            ],
            'brokerage.amountExGst' => [
                'present_if:brokerage.method,'.BrokerageMethod::ExGstDollar->value,
                'numeric',
            ],
            'brokerage.percentageExGst' => [
                'present_if:brokerage.method,'.BrokerageMethod::ExGstPercentage->value,
                'numeric',
            ],
            'repaymentType' => Rule::when(
                $productType?->supportsRepaymentType() ?? false,
                ['present', 'nullable', Rule::enum(RepaymentType::class)],
                'exclude',
            ),
            'itcApplies' => [
                'nullable',
                'boolean',
            ],
            'loanRate' => [
                'nullable',
                'numeric',
            ],
            'baseRate' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'isEffectiveRateAdjusted' => [
                'required',
                'boolean',
            ],
            'paymentFrequency' => [
                'required',
                new AcceptedEnum(Frequency::class),
            ],
            'paymentTerm' => [
                'required',
                'integer',
                'min:1',
            ],
            'paymentTerms' => [
                Rule::excludeIf($isUnsecured),
                'nullable',
                new AcceptedEnum(PaymentTerm::class),
            ],
            'regularRepayment' => [
                'nullable',
                'numeric',
            ],
            'isRegularRepaymentAdjusted' => [
                'required',
                'boolean',
            ],
            'monthlyAccountFees' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'lenderNotes' => [
                'nullable',
                'string',
            ],
            'isGstExempt' => [
                'required',
                'boolean',
            ],
            'gstFreeAmount' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'isCarLoan' => [
                'required',
                'boolean',
            ],
            'lctApplies' => [
                'required',
                'boolean',
            ],
            'isFuelEfficient' => [
                'required',
                'boolean',
            ],
            'settlementDate' => [
                'nullable',
                'date',
                'before_or_equal:tomorrow',
            ],
            'estimatedSettlement' => [
                'nullable',
                'date',
            ],
            'feeRequirements.personalLoanReason' => [
                Rule::excludeIf($isNotPersonalLoan),
                'nullable',
                new AcceptedEnum(PersonalLoanReason::class),
            ],
            'feeRequirements.saleType' => [
                Rule::excludeIf($isUnsecured),
                'nullable',
                new AcceptedEnum(SaleType::class),
            ],
            'feeRequirements.originationFee' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'feeRequirements.originationFeeFinanced' => [
                'required',
                'boolean',
            ],
            'feeRequirements.lenderRebate' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'feeRequirements.establishmentFee' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'feeRequirements.establishmentFeeFinanced' => [
                'required',
                'boolean',
            ],
            'feeRequirements.riskFee' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'feeRequirements.riskFeeFinanced' => [
                'required',
                'boolean',
            ],
            'feeRequirements.ppsrFee' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'feeRequirements.ppsrFeeFinanced' => [
                'required',
                'boolean',
            ],
            'feeRequirements.otherBankFees' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'feeRequirements.otherBankFeesFinanced' => [
                'required',
                'boolean',
            ],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'settlementDate' => $this->localDate('settlementDate'),
            'estimatedSettlementDate' => $this->localDate('estimatedSettlementDate'),
        ]);
    }
}
