<?php

declare(strict_types=1);

namespace App\Enablement\Data;

use App\Enablement\Http\Requests\UpdateLoanDetailsRequest;
use App\Enums\Applications\ProductType;
use App\Enums\FinancialMethod;
use App\Models\Application\Lender;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\PaymentTerm;
use App\Nodifi\Enum\Values\PersonalLoanReason;
use App\Nodifi\Enum\Values\SaleType;
use App\Nodifi\Money\Money;
use App\Nodifi\Support\FixedPayment;
use Brick\Math\BigDecimal;
use Carbon\CarbonInterface;
use RuntimeException;

final readonly class UpdateLoanDetailsData
{
    public function __construct(
        // General.
        public ProductType $productType,
        public ?Lender $lender,
        public ?string $otherLender,
        public ?string $loanReference,
        public ?string $lenderNotes,
        public ?PersonalLoanReason $personalLoanReason,

        // Payments.
        public ?Money $requiredLoanAmount,
        public int $paymentTerm,
        public FixedPayment $balloon,
        public ?float $baseRate,
        public ?float $loanRate,
        public ?Money $brokerage,
        public Frequency $paymentFrequency,
        public ?PaymentTerm $paymentTerms,
        public ?Money $monthlyRepayment,
        public ?Money $monthlyAccountFees,
        public ?SaleType $saleType,
        public ?CarbonInterface $settlementDate,
        public bool $isGstExempt,
        public Money $gstFreeAmount,
        public bool $isCarLoan,
        public bool $lctApplies,
        public bool $isFuelEfficient,

        // Fees.
        public ?Money $establishmentFee,
        public ?bool $establishmentFeeFinanced,
        public ?Money $riskFee,
        public ?bool $riskFeeFinanced,
        public ?Money $ppsrFee,
        public ?bool $ppsrFeeFinanced,
        public ?Money $otherBankFees,
        public ?bool $otherBankFeesFinanced,
        public ?Money $originationFee,
        public ?bool $originationFeeFinanced,
        public ?Money $lenderRebate,

        // Payout.
        public ?Money $payoutQuote,
        public ?Money $actualPayoutAmount,
        public ?CarbonInterface $payoutExpiry,
        public ?CarbonInterface $actualPayoutDate,
    ) {}

    public static function fromUpdateLoanDetailsRequest(UpdateLoanDetailsRequest $request)
    {
        return new self(
            productType: $request->enum('productType', ProductType::class) ?: throw new RuntimeException('Unable to resolve `productType` from request.'),
            lender: Lender::find($request->integer('lender')),
            otherLender: $request->input('otherLenderName'),
            loanReference: $request->input('loanReference'),
            lenderNotes: $request->input('lenderNotes'),
            personalLoanReason: PersonalLoanReason::tryFromNull($request->input('feeRequirements.personalLoanReason')),

            requiredLoanAmount: Money::makeWhen($request->input('requiredLoanAmount')),
            balloon: FixedPayment::forMethod(
                FinancialMethod::tryFromNull($request->input('balloon.method')) ?: FinancialMethod::Dollar,
                $request->money('balloon.amount'),
                $request->money('requiredLoanAmount'),
                BigDecimal::of($request->input('balloon.percentage') ?: 0),
            ),
            paymentTerm: $request->integer('paymentTerm'),
            loanRate: $request->float('loanRate'),
            baseRate: $request->float('baseRate'),
            brokerage: Money::makeWhen($request->input('brokerage')),
            paymentFrequency: Frequency::from($request->input('paymentFrequency')),
            paymentTerms: PaymentTerm::tryFrom($request->input('paymentTerms')),
            monthlyRepayment: Money::makeWhen($request->input('monthlyRepayment')),
            monthlyAccountFees: Money::makeWhen($request->input('monthlyAccountFees')),
            saleType: SaleType::tryFrom($request->input('feeRequirements.saleType')),
            settlementDate: $request->date('settlementDate'),
            isGstExempt: $request->boolean('isGstExempt'),
            gstFreeAmount: $request->money('gstFreeAmount'),
            isCarLoan: $request->boolean('isCarLoan'),
            lctApplies: $request->boolean('lctApplies'),
            isFuelEfficient: $request->boolean('isFuelEfficient'),

            establishmentFee: Money::make($request->input('feeRequirements.establishmentFee')),
            establishmentFeeFinanced: $request->boolean('feeRequirements.establishmentFeeFinanced'),
            riskFee: Money::make($request->input('feeRequirements.riskFee')),
            riskFeeFinanced: $request->boolean('feeRequirements.riskFeeFinanced'),
            ppsrFee: Money::make($request->input('feeRequirements.ppsrFee')),
            ppsrFeeFinanced: $request->boolean('feeRequirements.ppsrFeeFinanced'),
            otherBankFees: Money::make($request->input('feeRequirements.otherBankFees')),
            otherBankFeesFinanced: $request->boolean('feeRequirements.otherBankFeesFinanced'),
            originationFee: Money::make($request->input('feeRequirements.originationFee')),
            originationFeeFinanced: $request->boolean('feeRequirements.originationFeeFinanced'),
            lenderRebate: Money::make($request->input('feeRequirements.lenderRebate')),

            actualPayoutAmount: Money::makeWhen($request->input('payout.actualPayoutAmount')),
            payoutQuote: Money::makeWhen($request->input('payout.payoutQuote')),
            payoutExpiry: $request->date('payout.payoutQuoteExpiry'),
            actualPayoutDate: $request->date('payout.actualPayoutDate'),
        );
    }
}
