<?php

declare(strict_types=1);

namespace App\Calculators\StructuredPayments\Data;

use App\Calculators\StructuredPayments\AmortisationCalculator;
use App\Calculators\StructuredPayments\Enums\PaymentFrequency;
use App\Calculators\StructuredPayments\Requests\CalculateStructuredPaymentsRequest;
use App\Enums\FinancialMethod;
use App\Nodifi\Enum\Values\PaymentTerm;
use App\Nodifi\Money\Money;
use Brick\Math\BigDecimal;
use Brick\Math\RoundingMode;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

final readonly class Input
{
    private const float GST_MULTIPLIER = 0.1;

    private const float ITC_MULTIPLIER = 0.25;

    public FixedPayment $balloon;

    public FixedPayment $brokerage;

    public BigDecimal $balloonPercentage;

    public BigDecimal $brokeragePercentage;

    public Money $goalSeekValue;

    public Money $financedAmountExBrokerage;

    public Money $totalFinancedAmount;

    public Money $financedBrokerage;

    public Money $itcValue;

    public Money $brokerageGst;

    public Money $balloonExInterest;

    public BigDecimal $annualInterestRate;

    public BigDecimal $interestRatePerPeriod;

    public Term $term;

    public function __construct(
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

        // Funding requirements
        public Money $fundingAmount = new Money(0),
        public Money $depositAmount = new Money(0),
        public Money $tradeInAmount = new Money(0),
        public Money $payoutAmount = new Money(0),

        // Fee details
        public Money $upfrontFees = new Money(0),
        public Money $financedFees = new Money(0),
        public Money $monthlyFee = new Money(0),

        public bool $itcApplicable = false,

        public FinancialMethod $brokerageMethod = FinancialMethod::Dollar,
        public Money $brokerageAmount = new Money(0),

        public Collection $additionalPayments = new Collection,
    ) {
        $this->balloonPercentage = BigDecimal::of($balloonPercentage);
        $this->brokeragePercentage = BigDecimal::of($brokeragePercentage);

        $this->calculateTerm();
        $this->calculateInterestRates($annualInterestRate);
        $this->calculateFinancedAmount();
        $this->calculateBrokerage();
        $this->calculateFinancedBrokerage();
        $this->calculateTotalFinancedAmount();
        $this->calculateBalloon();

        $this->goalSeekValue = $this->paymentTerm->isInAdvance()
            ? $this->balloon->amount->toRational()->dividedBy(
                $this->interestRatePerPeriod->plus(1)
            )->toMoney()
            : $this->balloon->amount;
    }

    public static function fromCalculateStructuredPaymentsRequest(CalculateStructuredPaymentsRequest $request)
    {
        return new self(
            annualInterestRate: $request->float('wholesaleRate'),
            balloonPercentage: $request->float('balloon.percentage'),
            brokeragePercentage: $request->float('brokerage.percentage'),
            settlementDate: $request->date('estimatedSettlementDate'),
            paymentFrequency: $request->enum('paymentFrequency', PaymentFrequency::class),
            periods: $request->integer('term'),
            paymentTerm: PaymentTerm::from($request->string('paymentTerms')),
            balloonMethod: $request->enum('balloon.method', FinancialMethod::class),
            balloonAmount: Money::make($request->float('balloon.amount')),
            fundingAmount: Money::make($request->float('purchaseAmount')),
            depositAmount: Money::make($request->float('cashDeposit')),
            tradeInAmount: Money::make($request->float('tradeInAmount')),
            payoutAmount: Money::make($request->float('payoutAmount')),
            upfrontFees: Money::make($request->float('upfrontFees')),
            financedFees: Money::make($request->float('financedFees')),
            monthlyFee: Money::make($request->float('monthlyFee')),
            itcApplicable: $request->boolean('itcApplies'),
            brokerageMethod: $request->enum('brokerage.method', FinancialMethod::class),
            brokerageAmount: Money::make($request->float('brokerage.amount')),
            additionalPayments: $request->collect('structuredPayments')->map(AdditionalPayment::fromArray(...)),
        );
    }

    private function calculateTotalFinancedAmount(): void
    {
        $this->totalFinancedAmount = $this->financedAmountExBrokerage->add(
            $this->financedBrokerage
        );
    }

    private function calculateBalloon(): void
    {
        $this->balloon = FixedPayment::forMethod(
            method: $this->balloonMethod,
            ofAmount: $this->totalFinancedAmount,
            amount: $this->balloonAmount,
            percentage: $this->balloonPercentage,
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
        $this->brokerage = FixedPayment::forMethod(
            method: $this->brokerageMethod,
            amount: $this->brokerageAmount,
            ofAmount: $this->financedAmountExBrokerage,
            percentage: $this->brokeragePercentage,
        );

        $this->brokerageGst = $this->brokerage->amount->multipliedBy(self::GST_MULTIPLIER);
    }

    private function calculateFinancedAmount(): void
    {
        $this->financedAmountExBrokerage = $this->fundingAmount
            ->add(
                $this->payoutAmount,
                $this->financedFees,
            )
            ->minus($this->depositAmount)
            ->minus($this->tradeInAmount);
    }

    private function calculateInterestRates(float $annualInterestRate): void
    {
        $this->annualInterestRate = BigDecimal::of($annualInterestRate)->dividedBy(
            that: 100,
            scale: AmortisationCalculator::PRECISION,
            roundingMode: RoundingMode::HALF_EVEN,
        );

        $interestRatePerMonth = BigDecimal::of($this->annualInterestRate)->dividedBy(
            that: 12,
            scale: AmortisationCalculator::PRECISION,
            roundingMode: RoundingMode::HALF_EVEN,
        );

        $this->interestRatePerPeriod = match ($this->paymentFrequency) {
            PaymentFrequency::Fortnightly, PaymentFrequency::Weekly => $this->annualInterestRate->dividedBy(
                that: $this->paymentFrequency->annualMultiplier(),
                scale: AmortisationCalculator::PRECISION,
                roundingMode: RoundingMode::HALF_EVEN,
            ),
            default => BigDecimal::of(pow(
                bcadd('1', (string) $interestRatePerMonth->toFloat(), AmortisationCalculator::PRECISION),
                bcdiv('12', (string) $this->paymentFrequency->annualMultiplier(), AmortisationCalculator::PRECISION),
            ) - 1)->toScale(scale: AmortisationCalculator::SCALE, roundingMode: RoundingMode::HALF_EVEN)
        };
    }

    private function calculateTerm(): void
    {
        $this->term = Term::fromPeriods(
            $this->settlementDate,
            $this->periods,
            $this->paymentFrequency,
            $this->paymentTerm
        );
    }
}
