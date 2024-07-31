<?php

declare(strict_types=1);

namespace App\Calculators\StructuredPayments;

use App\Calculators\StructuredPayments\Data\FixedPayment;
use App\Calculators\StructuredPayments\Data\ScheduledPayment;
use App\Calculators\StructuredPayments\Enums\PaymentMode;
use App\Nodifi\Money\RationalMoney;
use Brick\Math\BigDecimal;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use MathPHP\Finance;

abstract class Amortise
{
    protected readonly RationalMoney $totalAmountPayable;

    protected FixedPayment $balloon;

    protected int $currentPeriod = 0;

    protected BigDecimal $interestRatePerPeriod;

    protected PaymentMode $paymentMode;

    protected int $periodCount;

    protected RationalMoney $previousPrincipal;

    protected RationalMoney $remainingPrincipal;

    protected RationalMoney $runningBalance;

    protected RationalMoney $standardPayment;

    protected RationalMoney $totalFinancedAmount;

    public function __construct(
        protected AmortisationCalculator $calculator,
        public Collection $schedule = new Collection,
    ) {
        $this->interestRatePerPeriod = $this->calculator->input->interestRatePerPeriod;
        $this->standardPayment = $this->calculator->standardPayment->toRational();
        $this->paymentMode = $this->calculator->input->paymentMode;
        $this->balloon = $this->calculator->input->balloon;
        $this->totalFinancedAmount = $this->calculator->input->totalFinancedAmount->toRational();
        $this->remainingPrincipal = $this->previousPrincipal = $this->totalFinancedAmount;
        $this->runningBalance = $this->totalAmountPayable = $this->calculator->totalAmountPayable->toRational();
    }

    public static function forCalculator(AmortisationCalculator $calculator): self
    {
        return match ($calculator->input->paymentMode) {
            PaymentMode::Arrears => new AmortiseInArrears($calculator),
            PaymentMode::Advance => new AmortiseInAdvance($calculator),
        };
    }

    abstract protected function firstPayment(CarbonInterface $paymentDate): ScheduledPayment;

    abstract protected function progressPayment(CarbonInterface $paymentDate): ScheduledPayment;

    abstract protected function lastPayment(CarbonInterface $paymentDate): ScheduledPayment;

    public function calculate(): Collection
    {
        foreach ($this->calculator->periods as $period => $date) {
            $this->calculateRunningBalance();

            $this->currentPeriod++;

            $this->schedule->push(match (true) {
                $period === 0 => $this->firstPayment($date),
                $this->isLastArrearsPayment($period), $this->isLastAdvancePayment($period) => $this->lastPayment($date),
                default => $this->progressPayment($date)
            });

            $this->remainingPrincipal = $this->calculateRemainingPrincipal();
        }

        return $this->schedule;
    }

    protected function calculateInterest(): BigDecimal
    {
        return BigDecimal::of(Finance::ipmt(
            rate: $this->interestRatePerPeriod->toFloat(),
            period: $this->currentPeriod,
            periods: $this->calculator->periodCount,
            present_value: $this->totalFinancedAmount->multipliedBy(-1)->toMoney()->toFloat(),
            future_value: $this->balloon->amount->toFloat(),
            beginning: $this->paymentMode === PaymentMode::Advance,
        ));
    }

    protected function calculatePrincipal(): BigDecimal
    {
        return BigDecimal::of(Finance::ppmt(
            rate: $this->interestRatePerPeriod->toFloat(),
            period: $this->currentPeriod,
            periods: $this->calculator->periodCount,
            present_value: $this->totalFinancedAmount->multipliedBy(-1)->toMoney()->toFloat(),
            future_value: $this->balloon->amount->toFloat(),
            beginning: $this->paymentMode === PaymentMode::Advance,
        ));
    }

    protected function calculateRemainingPrincipal(): RationalMoney
    {
        return $this->remainingPrincipal->multipliedBy(
            $this->interestRatePerPeriod->plus(1)
        );
    }

    private function calculateRunningBalance(): void
    {
        if ($this->isLastAdvancePayment($this->calculator->periods->key())) {
            return;
        }

        $this->runningBalance = $this->runningBalance->minus($this->standardPayment);
    }

    private function isLastArrearsPayment(int $period): bool
    {
        return ($period === $this->calculator->periodCount - 1)
            && $this->paymentMode === PaymentMode::Arrears;
    }

    private function isLastAdvancePayment(int $period): bool
    {
        return ($period === $this->calculator->periodCount)
            && $this->paymentMode === PaymentMode::Advance;
    }
}
