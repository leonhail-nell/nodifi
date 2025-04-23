<?php

declare(strict_types=1);

namespace App\Calculators\StructuredPayments\Data;

use App\Calculators\Constants;
use App\Calculators\StructuredPayments\Enums\PaymentFrequency;
use App\Calculators\StructuredPayments\Requests\CalculateStructuredPaymentsRequest;
use App\Enums\Applications\ProductType;
use App\Enums\FinancialMethod;
use App\Models\Application\Loan;
use App\Nodifi\Enum\Values\PaymentTerm;
use App\Nodifi\Money\Money;
use App\Nodifi\Support\FixedPayment;
use Brick\Math\BigDecimal;
use Brick\Math\RoundingMode;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use RuntimeException;

final readonly class Input
{
    public const float GST_MULTIPLIER = 0.1;

    private const float ITC_MULTIPLIER = 0.25;

    public FixedPayment $balloon;

    public FixedPayment $brokerage;

    public BigDecimal $balloonPercentage;

    public BigDecimal $brokeragePercentage;

    public Money $goalSeekValue;

    /**
     * The goal seek target is the key we look at when trying to balance payments
     * when working with additional payments that are part of the amortisation.
     */
    public int $goalSeekTarget;

    public Money $financedFees;

    public Money $upfrontFees;

    public Money $financedAmountExBrokerage;

    public Money $totalFinancedAmount;

    public Money $financedBrokerage;

    public Money $itcValue;

    public Money $brokerageGst;

    public Money $balloonExInterest;

    public BigDecimal $annualInterestRate;

    public BigDecimal $interestRatePerPeriod;

    public Term $term;

    // Lease / Novated Lease calculated values
    public Money $claimableGst;

    public Money $gstAmount;

    public Money $luxuryCarTax;

    public Money $luxuryCarTaxThreshold;

    public Money $nonClaimableGst;

    public Money $totalBalancePayable;
    // End Lease / Novated Lease calculated values

    /**
     * @param  \Illuminate\Support\Collection<int, \App\Calculators\StructuredPayments\Data\AdditionalPayment>  $additionalPayments
     */
    public function __construct(
        public ProductType $type,

        float $annualInterestRate = 0,
        float $balloonPercentage = 0,
        float $brokeragePercentage = 0,

        public CarbonInterface $settlementDate = new CarbonImmutable('today'),

        // Loan details
        public PaymentFrequency $paymentFrequency = PaymentFrequency::Monthly,
        public int $periods = 60,
        public PaymentTerm $paymentTerm = new PaymentTerm('In Arrears'),
        public FinancialMethod $balloonMethod = FinancialMethod::Dollar,
        public Money $balloonAmount = new Money(0),
        public Money $standardPaymentAdjustment = new Money(0),

        // Funding requirements
        public Money $fundingAmount = new Money(0),
        public Money $depositAmount = new Money(0),
        public Money $tradeInAmount = new Money(0),
        public Money $payoutAmount = new Money(0),
        public Money $financedPolicies = new Money(0),

        // Fee details
        public Money $originationFee = new Money(0),
        public bool $originationFeeFinanced = false,
        public Money $lenderRebate = new Money(0),
        public Money $establishmentFee = new Money(0),
        public bool $establishmentFeeFinanced = false,
        public Money $riskFee = new Money(0),
        public bool $riskFeeFinanced = false,
        public Money $ppsrFee = new Money(0),
        public bool $ppsrFeeFinanced = false,
        public Money $otherBankFees = new Money(0),
        public bool $otherBankFeesFinanced = false,
        public Money $monthlyFee = new Money(0),

        public bool $itcApplicable = false,

        public FinancialMethod $brokerageMethod = FinancialMethod::Dollar,
        public Money $brokerageAmount = new Money(0),

        // Lease / Novated Lease inputs
        public Money $costOfGoodsSubjectToGst = new Money(0),
        public Money $totalGstFreeAmount = new Money(0),
        public bool $isCarLoan = false,
        public bool $lctApplies = false,
        public bool $isFuelEfficient = false,

        public Collection $additionalPayments = new Collection(),

        public Money $purchaseAmount = new Money(0),
        public Money $purchaseAmountExGst = new Money(0),
        public bool $isGstExempt = false,
    ) {
        $this->balloonPercentage = BigDecimal::of($balloonPercentage);
        $this->brokeragePercentage = BigDecimal::of($brokeragePercentage);

        $this->calculateLeaseInputs();
        $this->financedFees = $this->calculateFinancedFees();
        $this->upfrontFees = $this->calculateUpfrontFees();

        // (Novated) Lease-specific calculations
        $this->calculateNonClaimableGst();
        $this->calculateLuxuryCarTax();
        $this->calculateTotalBalancePayable();
        // End (Novated) Lease-specific calculations

        $this->calculateTerm();
        $this->calculateInterestRates($annualInterestRate);
        $this->calculateFinancedAmount();
        $this->calculateBrokerage();
        $this->calculateFinancedBrokerage();
        $this->calculateTotalFinancedAmount();
        $this->calculateBalloon();
        [$this->goalSeekValue, $this->goalSeekTarget] = $this->calculateGoalSeek();
    }

    public static function fromCalculateStructuredPaymentsRequest(CalculateStructuredPaymentsRequest $request)
    {
        return new self(
            type: $request->enum('type', ProductType::class) ?: throw new RuntimeException('Unable to resolve `type` from request.'),
            annualInterestRate: $request->float('wholesaleRate'),
            balloonPercentage: $request->float('balloon.percentage'),
            brokeragePercentage: $request->float('brokerage.percentage'),
            settlementDate: $request->date('estimatedSettlementDate'),
            paymentFrequency: $request->enum('paymentFrequency', PaymentFrequency::class),
            periods: $request->integer('term'),
            paymentTerm: PaymentTerm::from($request->string('paymentTerms')),
            balloonMethod: $request->enum('balloon.method', FinancialMethod::class),
            balloonAmount: $request->money('balloon.amount'),
            standardPaymentAdjustment: $request->money('regularRepaymentAdjustment'),
            fundingAmount: $request->money('purchaseAmount'),
            depositAmount: $request->money('cashDeposit'),
            tradeInAmount: $request->money('tradeInAmount'),
            payoutAmount: $request->money('payoutAmount'),
            originationFee: $request->money('originationFee'),
            originationFeeFinanced: $request->boolean('originationFeeFinanced'),
            lenderRebate: $request->money('lenderRebate'),
            establishmentFee: $request->money('establishmentFee'),
            establishmentFeeFinanced: $request->boolean('establishmentFeeFinanced'),
            riskFee: $request->money('riskFee'),
            riskFeeFinanced: $request->boolean('riskFeeFinanced'),
            ppsrFee: $request->money('ppsrFee'),
            ppsrFeeFinanced: $request->boolean('ppsrFeeFinanced'),
            otherBankFees: $request->money('otherBankFees'),
            otherBankFeesFinanced: $request->boolean('otherBankFeesFinanced'),
            financedPolicies: $request->money('financedPolicies'),
            monthlyFee: $request->money('monthlyFee'),
            itcApplicable: $request->boolean('itcApplies'),
            brokerageMethod: $request->enum('brokerage.method', FinancialMethod::class),
            brokerageAmount: $request->money('brokerage.amount'),
            costOfGoodsSubjectToGst: $request->money('purchaseAmount'),
            totalGstFreeAmount: $request->money('gstFreeAmount'),
            isCarLoan: $request->boolean('isCarLoan'),
            lctApplies: $request->boolean('lctApplies'),
            isFuelEfficient: $request->boolean('fuelEfficient'),
            additionalPayments: $request->collect('structuredPayments')->map(AdditionalPayment::fromArray(...)),
            purchaseAmountExGst: $request->money('purchaseAmountExGst'),
            isGstExempt: $request->boolean('isGstExempt'),
        );
    }

    /**
     * This method is an instance method and used on an existing instance of Input.
     *
     * Because the constructor of Input calculates certain things such as interest rates it also
     * divides input interest rate figures by 100 however if the below method is used then the
     * calculation will occur twice.
     *
     * If the wholesale rate is 15% when Input is constructed it will divide this by 100 producing 0.15, if
     * we then call `withLoanDetails` on that instance we get a new instance where the input of the wholesale
     * rate is 0.15% which then in turn is then divided by 100 producing 0.0015% which is then used in all
     * the dependent calculations producing unexpected results.
     *
     * To deal with this `annualInterestRate` is multipled by 100 to return it to its intended input rate.
     */
    public function withLoanDetails(Loan $loan): self
    {
        return new self(
            type: $loan->product_type
                ?: ProductType::defaultForApplication($loan->application()->firstOrFail())
                ?: $this->type,
            annualInterestRate: $this->annualInterestRate->multipliedBy(100)->toFloat(),
            balloonPercentage: $this->balloonPercentage->toFloat(),
            brokeragePercentage: $this->brokeragePercentage->toFloat(),
            settlementDate: $this->settlementDate,
            paymentFrequency: $this->paymentFrequency,
            periods: $this->periods,
            paymentTerm: $this->paymentTerm,
            balloonMethod: $this->balloonMethod,
            balloonAmount: $this->balloonAmount,
            standardPaymentAdjustment: $this->standardPaymentAdjustment,
            fundingAmount: $this->fundingAmount,
            depositAmount: $this->depositAmount,
            tradeInAmount: $this->tradeInAmount,
            payoutAmount: $this->payoutAmount,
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
            financedPolicies: $this->financedPolicies,
            monthlyFee: $this->monthlyFee,
            itcApplicable: $this->itcApplicable,
            brokerageMethod: $this->brokerageMethod,
            brokerageAmount: $this->brokerageAmount,
            costOfGoodsSubjectToGst: $this->costOfGoodsSubjectToGst,
            totalGstFreeAmount: $this->totalGstFreeAmount,
            isCarLoan: $this->isCarLoan,
            lctApplies: $this->lctApplies,
            isFuelEfficient: $this->isFuelEfficient,
            additionalPayments: $this->additionalPayments,
            purchaseAmountExGst: $this->purchaseAmountExGst,
            isGstExempt: $this->isGstExempt,
        );
    }

    public function hasAdditionalPayments(): bool
    {
        return $this->additionalPayments->isNotEmpty();
    }

    private function calculateTotalFinancedAmount(): void
    {
        $this->totalFinancedAmount = $this->financedAmountExBrokerage->add(
            $this->financedBrokerage
        );
    }

    private function calculateBalloon(): void
    {
        $this->balloon = FixedPayment::amount(
            amount: $this->balloonAmount,
            ofAmount: $this->financedAmountExBrokerage,
        );

        $this->balloonExInterest = $this->balloon->amount->dividedBy(
            $this->interestRatePerPeriod->plus(1)
        );
    }

    private function calculateFinancedBrokerage(): void
    {
        $this->itcValue = match (true) {
            $this->itcApplicable => $this->brokerageGst->multipliedBy(self::ITC_MULTIPLIER),
            default => Money::make(0),
        };

        $this->financedBrokerage = $this->brokerage->amount->add($this->itcValue);
    }

    private function calculateBrokerage(): void
    {
        $this->brokerage = FixedPayment::amount(
            amount: $this->brokerageAmount,
            ofAmount: $this->financedAmountExBrokerage,
        );

        $this->brokerageGst = $this->brokerage->amount->multipliedBy(self::GST_MULTIPLIER);
    }

    private function calculateFinancedAmount(): void
    {
        $this->financedAmountExBrokerage = match ($this->type) {
            ProductType::LeaseNovatedLease => $this->totalBalancePayable->minus(
                $this->claimableGst
            )->add($this->financedPolicies),
            ProductType::RentalOperatingLease => $this->purchaseAmountExGst
                ->add(
                    $this->payoutAmount,
                    $this->financedFees,
                    $this->financedPolicies
                )
                ->minus($this->depositAmount)
                ->minus($this->tradeInAmount),
            default => $this->fundingAmount
                ->add(
                    $this->payoutAmount,
                    $this->financedFees,
                    $this->type->supportsPolicyPurchases() ? $this->financedPolicies : Money::make(0)
                )
                ->minus($this->depositAmount)
                ->minus($this->tradeInAmount)
        };
    }

    private function calculateInterestRates(float $annualInterestRate): void
    {
        $this->annualInterestRate = BigDecimal::of($annualInterestRate)->dividedBy(
            that: 100,
            scale: Constants::DEFAULT_PRECISION,
            roundingMode: RoundingMode::HALF_EVEN,
        );

        $interestRatePerMonth = BigDecimal::of($this->annualInterestRate)->dividedBy(
            that: 12,
            scale: Constants::DEFAULT_PRECISION,
            roundingMode: RoundingMode::HALF_EVEN,
        );

        $this->interestRatePerPeriod = match ($this->paymentFrequency) {
            PaymentFrequency::Fortnightly, PaymentFrequency::Weekly => $this->annualInterestRate->dividedBy(
                that: $this->paymentFrequency->annualMultiplier(),
                scale: Constants::DEFAULT_PRECISION,
                roundingMode: RoundingMode::HALF_EVEN,
            ),
            default => BigDecimal::of(pow(
                BigDecimal::one()->plus($interestRatePerMonth->toFloat())->toFloat(),
                BigDecimal::of(12)->dividedBy($this->paymentFrequency->annualMultiplier())->toFloat(),
            ))->minus(1)->toScale(scale: Constants::DEFAULT_SCALE, roundingMode: RoundingMode::HALF_EVEN)
        };
    }

    private function calculateLeaseInputs(): void
    {
        if ($this->isCarLoan === false || $this->type !== ProductType::LeaseNovatedLease) {
            $this->claimableGst = Money::make(0);
            $this->gstAmount = Money::make(0);

            return;
        }

        $this->gstAmount = $this->costOfGoodsSubjectToGst->toRational()->dividedBy(10)->toMoney();
        $this->claimableGst = Money::min(
            $this->gstAmount,
            Money::make(config('calculators.amortisation.novated_lease.claimable_gst'))
        );
    }

    private function calculateLuxuryCarTax(): void
    {
        $this->luxuryCarTaxThreshold = Money::make(
            $this->isFuelEfficient
                ? config('calculators.amortisation.novated_lease.fuel_efficient_limit')
                : config('calculators.amortisation.novated_lease.non_fuel_efficient_limit')
        );

        if (! $this->lctApplies) {
            $this->luxuryCarTax = Money::make(0);

            return;
        }

        $costOfGoodsIncGst = $this->costOfGoodsSubjectToGst->plus($this->gstAmount);

        if ($costOfGoodsIncGst->isLessThanOrEqualTo($this->luxuryCarTaxThreshold)) {
            $this->luxuryCarTax = Money::make(0);

            return;
        }

        $this->luxuryCarTax = $costOfGoodsIncGst
            ->minus($this->luxuryCarTaxThreshold)
            ->toRational()
            ->dividedBy(1.1)
            ->multipliedBy(0.33)
            ->toMoney();
    }

    private function calculateNonClaimableGst(): void
    {
        if (! $this->isCarLoan) {
            $this->nonClaimableGst = Money::make(0);

            return;
        }

        $this->nonClaimableGst = Money::max(
            $this->gstAmount->minus($this->claimableGst),
            Money::make(0)
        );
    }

    private function calculateTerm(): void
    {
        $this->term = Term::fromPeriods(
            settlementDate: $this->settlementDate,
            periods: $this->periods,
            frequency: $this->paymentFrequency,
            paymentTerm: $this->paymentTerm,
            isInclusive: $this->paymentTerm->isInAdvance() && $this->balloonAmount->isPositive(),
        );
    }

    private function calculateTotalBalancePayable(): void
    {
        if ($this->type !== ProductType::LeaseNovatedLease) {
            $this->totalBalancePayable = Money::make(0);

            return;
        }

        $this->totalBalancePayable = $this->costOfGoodsSubjectToGst
            ->plus($this->totalGstFreeAmount)
            ->plus($this->luxuryCarTax)
            ->plus($this->financedFees)
            ->plus($this->gstAmount);
    }

    /**
     * @return array{\App\Nodifi\Money\Money, int}
     */
    private function calculateGoalSeek(): array
    {
        return [
            $this->paymentTerm->isInAdvance()
                ? $this->balloon->amount->toRational()->dividedBy($this->interestRatePerPeriod->plus(1))->toMoney()
                : $this->balloon->amount,

            match (true) {
                $this->hasAdditionalPayments() &&
                $this->balloon->amount->isPositive() &&
                $this->paymentTerm->isInAdvance() => $this->periods + 1,

                $this->hasAdditionalPayments() => $this->periods,

                default => $this->periods - 1,
            },
        ];
    }

    private function calculateFinancedFees(): Money
    {
        $financedFees = collect([
            $this->originationFeeFinanced ? Money::make($this->originationFee) : Money::make(0),
            $this->establishmentFeeFinanced ? Money::make($this->establishmentFee) : Money::make(0),
            $this->riskFeeFinanced ? Money::make($this->riskFee) : Money::make(0),
            $this->ppsrFeeFinanced ? Money::make($this->ppsrFee) : Money::make(0),
            $this->otherBankFeesFinanced ? Money::make($this->otherBankFees) : Money::make(0),
        ]);

        return Money::make(0)->add(...$financedFees);
    }

    private function calculateUpfrontFees(): Money
    {
        $upfrontFees = collect([
            ! $this->originationFeeFinanced ? Money::make($this->originationFee) : Money::make(0),
            ! $this->establishmentFeeFinanced ? Money::make($this->establishmentFee) : Money::make(0),
            ! $this->riskFeeFinanced ? Money::make($this->riskFee) : Money::make(0),
            ! $this->ppsrFeeFinanced ? Money::make($this->ppsrFee) : Money::make(0),
            ! $this->otherBankFeesFinanced ? Money::make($this->otherBankFees) : Money::make(0),
        ]);

        return Money::make(0)->add(...$upfrontFees);
    }
}
