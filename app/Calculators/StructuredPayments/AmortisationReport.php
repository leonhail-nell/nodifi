<?php

declare(strict_types=1);

namespace App\Calculators\StructuredPayments;

use App\Calculators\StructuredPayments\Data\AdditionalPayment;
use App\Calculators\StructuredPayments\Data\AmortisationFormData;
use App\Calculators\StructuredPayments\Data\ScheduledPayment;
use App\Models\Application\Application;
use App\Nodifi\Money\Money;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use InvalidArgumentException;

final readonly class AmortisationReport
{
    public Collection $nextTwelveMonths;

    public Money $nextTwelveMonthsPayments;

    public Money $payment;

    public Money $remainingBalance;

    /** @var \Illuminate\Support\Collection<int, \App\Calculators\StructuredPayments\Data\ScheduledPayment> */
    public Collection $schedule;

    /** @var \Illuminate\Support\Collection<int, \App\Calculators\StructuredPayments\Data\AdditionalPayment> */
    public Collection $scheduledPayments;

    private AmortisationCalculator $calculator;

    public function __construct(
        Application $application,
        public CarbonInterface $reportDate = new CarbonImmutable('now'),
    ) {
        throw_unless(
            filled($application->loan),
            new InvalidArgumentException('Application has no loan.'),
        );

        $this->calculator = AmortisationCalculator::fromInput(
            AmortisationFormData::fromApplication($application)->toInput()
        );

        $this->payment = $this->calculator->actualPaymentAmount;

        $this->filterSchedule();
        $this->calculateNextTwelveMonths();

        // Add the payment amount to the remaining balance here, as the remaining
        // balance for this entry is actually the amount after payment is made.
        $this->remainingBalance = $this->schedule->first()?->runningBalance->plus(
            $this->schedule->first()->amount,
        ) ?: Money::make(0);
    }

    private function filterSchedule(): void
    {
        $this->schedule = $this->calculator->schedule->filter(
            fn (ScheduledPayment $payment) => $payment->date->isAfter($this->reportDate)
        );

        $this->scheduledPayments = $this->calculator->additionalPayments->filter(
            fn (AdditionalPayment $payment) => $payment->date->isAfter($this->reportDate)
        );
    }

    private function calculateNextTwelveMonths(): void
    {
        $this->nextTwelveMonths = $this->schedule->reject(
            fn (ScheduledPayment $payment) => $payment->date->isAfter($this->reportDate->addMonths(12))
        );

        $this->nextTwelveMonthsPayments = $this->nextTwelveMonths->reduce(
            fn (Money $carry, ScheduledPayment $payment) => $carry->plus($payment->amount),
            Money::make(0),
        );
    }
}
