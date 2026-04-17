<?php

declare(strict_types=1);

namespace App\Calculators\StructuredPayments;

use App\Calculators\Constants;
use App\Calculators\StructuredPayments\Data\AdditionalPayment;
use App\Calculators\StructuredPayments\Data\Input;
use App\Calculators\StructuredPayments\Data\ScheduledPayment;
use App\Calculators\StructuredPayments\Exceptions\InvalidInputException;
use App\Enums\Applications\ProductType;
use App\Nodifi\Money\Money;
use Brick\Math\BigDecimal;
use Brick\Math\RoundingMode;
use Brick\Money\Money as BrickMoney;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use MathPHP\Finance;

class AmortisationCalculator
{
    public Money $actualPaymentAmount;

    /** @var Collection<int, AdditionalPayment> */
    public Collection $additionalPayments;

    public BigDecimal $effectiveRate;

    public BigDecimal $effectiveRatePerPeriod;

    public CarbonInterface $firstPaymentDate;

    public CarbonInterface $lastPaymentDate;

    public int $periodCount;

    /** @var Collection<int, CarbonInterface> */
    public Collection $periods;

    /** @var Collection<int, ScheduledPayment> */
    public Collection $schedule;

    public Money $standardPayment;

    public Money $totalAmountPayable;

    // (Novated) Lease-specific properties
    public Money $repaymentExGst;

    public Money $repaymentGstAmount;

    public Money $repaymentTotalIncGst;
    // End (Novated) Lease-specific properties

    public function __construct(
        public Input $input,
        public Money $balancedPayment = new Money(0),
        public Money $adjustedBalancedPayment = new Money(0),
    ) {
        throw_unless(
            $input->type->supportsStructuredPayments(),
            InvalidInputException::unsupportedProductType($input->type),
        );

        throw_if(
            $input->isInterestOnly() && ! $input->type->supportsRepaymentType(),
            InvalidInputException::interestOnlyNotSupportedForProductType($input->type),
        );

        throw_if(
            $input->isInterestOnly() && $input->balloonAmount->isPositive(),
            InvalidInputException::interestOnlyDoesNotSupportBalloon(),
        );

        throw_if(
            $input->isInterestOnly() && $input->hasAdditionalPayments(),
            InvalidInputException::interestOnlyDoesNotSupportStructuredPayments(),
        );

        $this->aggregateAdditionalPayments();
        $this->calculateRepaymentPeriods();
        $this->calculateStandardPayment();
        $this->calculateEffectiveRate();
        $this->calculateTotalAmountPayable();
        $this->calculateLeaseFields();

        $this->actualPaymentAmount = $this->adjustedBalancedPayment->isPositive()
            ? $this->adjustedBalancedPayment
            : $this->balancedPayment;

        $this->calculateAmortisationSchedule();
    }

    public static function fromInput(Input $input): self
    {
        return match (true) {
            $input->additionalPayments->isNotEmpty() && ! $input->isInterestOnly() => new BalancedAmortisationCalculator(
                input: $input,
                adjustedBalancedPayment: $input->standardPaymentAdjustment,
            ),
            default => new AmortisationCalculator(
                input: $input,
                adjustedBalancedPayment: $input->standardPaymentAdjustment,
            ),
        };
    }

    public function hasAdditionalPayments(): bool
    {
        return $this->additionalPayments->isNotEmpty();
    }

    protected function calculateTotalAmountPayable(): void
    {
        $this->totalAmountPayable = $this->balancedPayment
            ->multipliedBy($this->periodCount)
            ->plus($this->input->isInterestOnly()
                ? $this->input->totalFinancedAmount
                : $this->input->balloon->amount);
    }

    protected function principalPaid(): Money
    {
        return $this->schedule->reduce(
            fn (Money $carry, ScheduledPayment $payment) => Money::make($carry->plus($payment->principal->getAmount())),
            Money::make(0),
        );
    }

    private function aggregateAdditionalPayments()
    {
        $this->additionalPayments = $this->input->additionalPayments
            ->groupBy('period')
            ->map(fn (Collection $payments, int $period) => new AdditionalPayment(
                period: $period,
                date: $payments->first()->date,
                amount: $payments->reduce(
                    fn (BrickMoney|Money $carry, AdditionalPayment $payment, int $key) => $carry->plus($payment->amount), Money::make(0)
                ),
                plusRegularPayment: $payments->filter->plusRegularPayment->isNotEmpty(),
            ))
            ->values();
    }

    private function calculateAmortisationSchedule(): void
    {
        $this->schedule = Amortise::forCalculator($this)->calculate();
    }

    private function calculateEffectiveRate()
    {
        if ($this->standardPayment->isZero()) {
            $this->effectiveRate = $this->effectiveRatePerPeriod = BigDecimal::zero()->toScale(5);

            return;
        }

        if ($this->input->isInterestOnly()) {
            $this->effectiveRatePerPeriod = $this->input->interestRatePerPeriod;

            $this->effectiveRate = $this->effectiveRatePerPeriod
                ->multipliedBy($this->input->paymentFrequency->annualMultiplier())
                ->toScale(Constants::DEFAULT_SCALE, RoundingMode::HALF_EVEN);

            return;
        }

        $effectiveRatePerPeriod = Finance::rate(
            periods: $this->periodCount,
            payment: $this->standardPayment->toFloat(),
            present_value: $this->input->financedAmountExBrokerage->negated()->toFloat(),
            future_value: $this->input->balloon->amount->toFloat(),
            beginning: $this->input->paymentTerm->isInAdvance(),
        );

        $this->effectiveRatePerPeriod = BigDecimal::of(is_nan($effectiveRatePerPeriod) ? 0 : $effectiveRatePerPeriod);

        $this->effectiveRate = $this->effectiveRatePerPeriod
            ->multipliedBy($this->input->paymentFrequency->annualMultiplier())
            ->toScale(Constants::DEFAULT_SCALE, RoundingMode::HALF_EVEN);
    }

    private function calculateLeaseFields(): void
    {
        if (! in_array($this->input->type, [
            ProductType::LeaseNovatedLease,
            ProductType::RentalOperatingLease,
        ])) {
            $this->repaymentExGst = Money::make(0);
            $this->repaymentGstAmount = Money::make(0);
            $this->repaymentTotalIncGst = Money::make(0);

            return;
        }

        if ($this->input->type === ProductType::LeaseNovatedLease) {
            $this->repaymentExGst = $this->balancedPayment;
            $this->repaymentGstAmount = $this->balancedPayment->multipliedBy(Input::GST_MULTIPLIER);
            $this->repaymentTotalIncGst = $this->repaymentExGst->plus($this->repaymentGstAmount);

            return;
        }

        if ($this->input->type === ProductType::RentalOperatingLease) {
            $this->repaymentExGst = $this->balancedPayment;
            $this->repaymentGstAmount = $this->input->isGstExempt
                ? Money::make(0)
                : $this->balancedPayment->toRational()->dividedBy(10)->toMoney();
            $this->repaymentTotalIncGst = $this->repaymentExGst->plus($this->repaymentGstAmount);

            return;
        }
    }

    private function calculateRepaymentPeriods()
    {
        $this->periods = $this->input->term->periods();

        $this->periodCount = $this->input->periods;
        $this->firstPaymentDate = $this->periods->first();
        $this->lastPaymentDate = $this->periods->last();
    }

    private function calculateStandardPayment(): void
    {
        $this->standardPayment = $this->input->isInterestOnly()
            ? $this->input->totalFinancedAmount->multipliedBy($this->input->interestRatePerPeriod)
            : Money::make(Finance::pmt(
                rate: $this->input->interestRatePerPeriod->toFloat(),
                periods: $this->periodCount,
                present_value: $this->input->totalFinancedAmount->negated()->toFloat(),
                future_value: $this->input->balloon->amount->toFloat(),
                beginning: $this->input->paymentTerm->isInAdvance(),
            ));

        if ($this->balancedPayment->isZero()) {
            $this->balancedPayment = $this->standardPayment;
        }
    }
}
