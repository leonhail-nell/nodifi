<?php

declare(strict_types=1);

namespace App\Calculators\StructuredPayments;

use App\Calculators\StructuredPayments\Data\Input;
use App\Nodifi\Money\Money;
use Brick\Math\BigDecimal;
use Brick\Math\BigRational;
use Brick\Math\RoundingMode;
use Carbon\CarbonInterface;
use Carbon\CarbonPeriod;
use Illuminate\Support\Collection;
use MathPHP\Finance;

final readonly class AmortisationCalculator
{
    public const int PRECISION = 7;

    public const int SCALE = 7;

    public BigDecimal $effectiveRate;

    public CarbonInterface $firstPaymentDate;

    public CarbonInterface $lastPaymentDate;

    public int $periodCount;

    public CarbonPeriod $periods;

    /** @var \Illuminate\Support\Collection<\App\Calculators\StructuredPayments\Data\ScheduledPayment> */
    public Collection $schedule;

    public Money $standardPayment;

    public Money $totalAmountPayable;

    public function __construct(
        public Input $input,
    ) {
        $this->calculateRepaymentPeriods();
        $this->calculateStandardPayment();
        $this->calculateEffectiveRate();
        $this->calculateTotalAmountPayable();
        $this->calculateAmortisationSchedule();
    }

    private function calculateAmortisationSchedule(): void
    {
        $this->schedule = Amortise::forCalculator($this)->calculate();
    }

    private function calculateEffectiveRate()
    {
        if ($this->standardPayment->isZero()) {
            $this->effectiveRate = BigDecimal::zero()->toScale(5);

            return;
        }

        $rate = Finance::rate(
            periods: $this->periodCount,
            payment: $this->standardPayment->toFloat(),
            present_value: $this->input->financedAmountExBrokerage->negated()->toFloat(),
            future_value: $this->input->balloon->amount->toFloat(),
            beginning: $this->input->paymentTerm->isInAdvance(),
        );

        $this->effectiveRate = BigRational::of($rate)
            ->multipliedBy($this->input->paymentFrequency->annualMultiplier())
            ->toScale(self::SCALE, RoundingMode::HALF_EVEN);
    }

    private function calculateRepaymentPeriods()
    {
        $this->periods = CarbonPeriod::start($this->input->term->startDate, inclusive: true)
            ->end($this->input->term->endDate, inclusive: $this->input->paymentTerm->isInAdvance())
            ->interval($this->input->paymentFrequency->interval());

        $this->periodCount = $this->input->periods;
        $this->firstPaymentDate = $this->periods->first();
        $this->lastPaymentDate = $this->periods->last();
    }

    private function calculateStandardPayment(): void
    {
        $this->standardPayment = Money::make(Finance::pmt(
            rate: $this->input->interestRatePerPeriod->toFloat(),
            periods: $this->periodCount,
            present_value: $this->input->totalFinancedAmount->negated()->toFloat(),
            future_value: $this->input->balloon->amount->toFloat(),
            beginning: $this->input->paymentTerm->isInAdvance(),
        ));
    }

    private function calculateTotalAmountPayable(): void
    {
        $this->totalAmountPayable = $this->standardPayment
            ->multipliedBy($this->periodCount)
            ->plus($this->input->balloon->amount);
    }
}
