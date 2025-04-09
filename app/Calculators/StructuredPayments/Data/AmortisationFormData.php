<?php

declare(strict_types=1);

namespace App\Calculators\StructuredPayments\Data;

use App\Calculators\Data\CalculatorInput;
use App\Calculators\StructuredPayments\Data\Input\FixedPayment;
use App\Calculators\StructuredPayments\Data\Input\ScheduledPayment;
use App\Calculators\StructuredPayments\Enums\PaymentFrequency;
use App\Data\LenderData;
use App\Enablement\Quotes\Contracts\DetailsQuote;
use App\Enums\Applications\ProductType;
use App\Models\Application\Lender;
use App\Models\Application\Loan;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\PaymentTerm;
use App\Nodifi\Enum\Values\PersonalLoanReason;
use App\Nodifi\Money\Money;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Date;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class AmortisationFormData extends CalculatorInput implements DetailsQuote
{
    public function __construct(
        public string $name,
        public ProductType $type,
        public CarbonInterface $estimatedSettlementDate,
        public string $purchaseAmountExGst,
        public bool $isGstExempt,
        public string $purchaseAmount,
        public string $cashDeposit,
        public string $tradeInAmount,
        public string $payoutAmount,
        public string $financedPolicies,
        public bool $isCarLoan,
        public bool $lctApplies,
        public bool $fuelEfficient,
        public string $gstFreeAmount,
        public PaymentTerm $paymentTerms,
        public string $loanReason,
        public string $term,
        public PaymentFrequency $paymentFrequency,
        public string $wholesaleRate,
        public FixedPayment $balloon,
        public string $originationFee,
        public bool $originationFeeFinanced,
        public string $lenderRebate,
        public string $establishmentFee,
        public bool $establishmentFeeFinanced,
        public string $riskFee,
        public bool $riskFeeFinanced,
        public string $ppsrFee,
        public bool $ppsrFeeFinanced,
        public string $otherBankFees,
        public bool $otherBankFeesFinanced,
        public string $monthlyFee,
        public FixedPayment $brokerage,
        public bool $itcApplies,
        /** @var \App\Calculators\StructuredPayments\Data\Input\ScheduledPayment[] */
        public array $structuredPayments,
        public string $regularRepaymentAdjustment,
        public string $notes,
        public ?LenderData $lender = null,
        public ?string $otherLenderName = null,
    ) {}

    public static function fromArray(array $input): static
    {
        $estimatedSettlementDate = $input['estimatedSettlementDate'] ?? Date::today();
        $lenderSlug = match (true) {
            array_key_exists('lender', $input) && ! is_array($input['lender']) => $input['lender'],
            array_key_exists('lender', $input) && array_key_exists('slug', $input['lender']) => $input['lender']['slug'],
            default => null,
        };

        return new self(
            name: $input['name'] ?? '',
            type: ProductType::from($input['type'] ?? ''),
            estimatedSettlementDate: rescue(
                callback: fn () => Date::createFromFormat('d/m/Y', $estimatedSettlementDate),
                rescue: fn () => Date::parse($estimatedSettlementDate),
                report: false,
            ),
            purchaseAmountExGst: $input['purchaseAmountExGst'] ?? '0.00',
            isGstExempt: (bool) ($input['isGstExempt'] ?? ''),
            purchaseAmount: $input['purchaseAmount'] ?? '0.00',
            cashDeposit: $input['cashDeposit'] ?? '0.00',
            tradeInAmount: $input['tradeInAmount'] ?? '0.00',
            payoutAmount: $input['payoutAmount'] ?? '0.00',
            financedPolicies: $input['financedPolicies'] ?? '0.00',
            isCarLoan: (bool) ($input['isCarLoan'] ?? ''),
            lctApplies: (bool) ($input['lctApplies'] ?? ''),
            fuelEfficient: (bool) ($input['fuelEfficient'] ?? ''),
            gstFreeAmount: $input['gstFreeAmount'] ?? '0.00',
            paymentTerms: PaymentTerm::tryFrom($input['paymentTerms'] ?? '') ?: PaymentTerm::inArrears(),
            loanReason: (string) PersonalLoanReason::tryFrom($input['loanReason'] ?? null) ?: '',
            term: $input['term'] ?? '60',
            paymentFrequency: PaymentFrequency::tryFrom($input['paymentFrequency'] ?? '') ?: PaymentFrequency::Monthly,
            wholesaleRate: $input['wholesaleRate'] ?? '5.00',
            balloon: FixedPayment::fromArray($input['balloon'] ?? []),
            originationFee: Money::make($input['originationFee'] ?? null)->toDecimal(),
            originationFeeFinanced: (bool) ($input['originationFeeFinanced'] ?? false),
            lenderRebate: Money::make($input['lenderRebate'] ?? null)->toDecimal(),
            establishmentFee: Money::make($input['establishmentFee'] ?? null)->toDecimal(),
            establishmentFeeFinanced: (bool) ($input['establishmentFeeFinanced'] ?? false),
            riskFee: Money::make($input['riskFee'] ?? null)->toDecimal(),
            riskFeeFinanced: (bool) ($input['riskFeeFinanced'] ?? false),
            ppsrFee: Money::make($input['ppsrFee'] ?? null)->toDecimal(),
            ppsrFeeFinanced: (bool) ($input['ppsrFeeFinanced'] ?? false),
            otherBankFees: Money::make($input['otherBankFees'] ?? null)->toDecimal(),
            otherBankFeesFinanced: (bool) ($input['otherBankFeesFinanced'] ?? false),
            monthlyFee: Money::make($input['monthlyFee'] ?? null)->toDecimal(),
            brokerage: FixedPayment::fromArray($input['brokerage'] ?? []),
            itcApplies: (bool) ($input['itcApplies'] ?? ''),
            structuredPayments: collect($input['structuredPayments'] ?? [])->map(ScheduledPayment::fromArray(...))->toArray(),
            regularRepaymentAdjustment: $input['regularRepaymentAdjustment'] ?? '0.00',
            notes: $input['notes'] ?? '',
            lender: filled($lenderSlug)
                ? LenderData::tryFrom(Lender::where('slug', $lenderSlug)->first())
                : null,
            otherLenderName: $input['otherLenderName'] ?? '',
        );
    }

    public function quoteName(): string
    {
        return $this->name;
    }

    public function productType(): string
    {
        return $this->type->toLabel();
    }

    public function balloonAmount(): ?float
    {
        return filled($amount = $this->balloon->amount) ? (float) $amount : null;
    }

    public function loanAmount(): ?float
    {
        return filled($amount = $this->purchaseAmount) ? (float) $amount : null;
    }

    public function loanTerm(): ?int
    {
        return filled($term = $this->term) ? (int) $this->term : null;
    }

    public function loanFrequency(): ?Frequency
    {
        return filled($term = $this->paymentFrequency) ? $this->paymentFrequency->toFrequencyValue() : null;
    }

    public function lenderName(): ?string
    {
        return filled($this->otherLenderName) ? $this->otherLenderName : $this->lender?->name;
    }

    public function toInput(): Input
    {
        return new Input(
            type: $this->type,
            annualInterestRate: (float) $this->wholesaleRate,
            balloonPercentage: (float) $this->balloon->percentage,
            brokeragePercentage: (float) $this->brokerage->percentage,
            settlementDate: $this->estimatedSettlementDate,
            paymentFrequency: $this->paymentFrequency,
            periods: (int) $this->term,
            paymentTerm: $this->paymentTerms,
            balloonMethod: $this->balloon->method,
            balloonAmount: Money::make($this->balloon->amount),
            standardPaymentAdjustment: Money::make($this->regularRepaymentAdjustment),
            fundingAmount: Money::make($this->purchaseAmount),
            depositAmount: Money::make($this->cashDeposit),
            tradeInAmount: Money::make($this->tradeInAmount),
            payoutAmount: Money::make($this->payoutAmount),
            originationFee: Money::make($this->originationFee),
            originationFeeFinanced: $this->originationFeeFinanced,
            lenderRebate: Money::make($this->lenderRebate),
            establishmentFee: Money::make($this->establishmentFee),
            establishmentFeeFinanced: $this->establishmentFeeFinanced,
            riskFee: Money::make($this->riskFee),
            riskFeeFinanced: $this->riskFeeFinanced,
            ppsrFee: Money::make($this->ppsrFee),
            ppsrFeeFinanced: $this->ppsrFeeFinanced,
            otherBankFees: Money::make($this->otherBankFees),
            otherBankFeesFinanced: $this->otherBankFeesFinanced,
            financedPolicies: Money::make($this->financedPolicies),
            monthlyFee: Money::make($this->monthlyFee),
            itcApplicable: $this->itcApplies,
            brokerageMethod: $this->brokerage->method,
            brokerageAmount: Money::make($this->brokerage->amount),
            costOfGoodsSubjectToGst: Money::make($this->purchaseAmount),
            totalGstFreeAmount: Money::make($this->gstFreeAmount),
            isCarLoan: $this->isCarLoan,
            lctApplies: $this->lctApplies,
            isFuelEfficient: $this->fuelEfficient,
            additionalPayments: collect($this->structuredPayments)->map(AdditionalPayment::fromArray(...)),
            purchaseAmountExGst: Money::make($this->purchaseAmountExGst),
            isGstExempt: $this->isGstExempt,
        );
    }

    public function withLoanDetails(Loan $loan): self
    {
        return new self(
            name: $this->name,
            type: $loan->product_type
                ?: ProductType::defaultForApplication($loan->application()->firstOrFail())
                ?: $this->type,
            estimatedSettlementDate: $this->estimatedSettlementDate,
            purchaseAmountExGst: $this->purchaseAmountExGst,
            isGstExempt: $this->isGstExempt,
            purchaseAmount: $this->purchaseAmount,
            cashDeposit: $this->cashDeposit,
            tradeInAmount: $this->tradeInAmount,
            payoutAmount: $this->payoutAmount,
            financedPolicies: $this->financedPolicies,
            isCarLoan: $this->isCarLoan,
            lctApplies: $this->lctApplies,
            fuelEfficient: $this->fuelEfficient,
            gstFreeAmount: $this->gstFreeAmount,
            paymentTerms: $this->paymentTerms,
            loanReason: (string) PersonalLoanReason::tryFrom($loan->personal_loan_reason) ?: '',
            term: $this->term,
            paymentFrequency: $this->paymentFrequency,
            wholesaleRate: $this->wholesaleRate,
            balloon: $this->balloon,
            originationFee: $this->originationFee,
            originationFeeFinanced: $this->originationFeeFinanced,
            lenderRebate: $this->lenderRebate,
            establishmentFee: $this->establishmentFee,
            establishmentFeeFinanced: $this->establishmentFeeFinanced,
            riskFee: $this->riskFee,
            riskFeeFinanced: $this->riskFeeFinanced,
            ppsrFee: $this->ppsrFee,
            ppsrFeeFinanced: $this->ppsrFeeFinanced,
            otherBankFees: $this->otherBankFees,
            otherBankFeesFinanced: $this->otherBankFeesFinanced,
            monthlyFee: $this->monthlyFee,
            brokerage: $this->brokerage,
            itcApplies: $this->itcApplies,
            structuredPayments: $this->structuredPayments,
            regularRepaymentAdjustment: $this->regularRepaymentAdjustment,
            notes: $this->notes,
            lender: $this->lender,
            otherLenderName: $this->otherLenderName,
        );
    }
}
