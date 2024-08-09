<?php

declare(strict_types=1);

namespace App\Calculators\StructuredPayments;

use App\Calculators\StructuredPayments\Data\AdditionalPayment;
use App\Calculators\StructuredPayments\Data\ScheduledPayment;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

abstract class AmortiseWithAdditionalPayments extends Amortise
{
    /**
     * @param  \Illuminate\Support\Collection<int, \App\Calculators\StructuredPayments\Data\ScheduledPayment>  $schedule
     * @param  \Illuminate\Support\Collection<int, \App\Calculators\StructuredPayments\Data\AdditionalPayment>  $schedule
     */
    public function __construct(
        protected AmortisationCalculator $calculator,
        public Collection $schedule,
        public Collection $additionalPayments,
    ) {
        parent::__construct($calculator, $schedule);
    }

    /**
     * @return \Illuminate\Support\Collection<int, \App\Calculators\StructuredPayments\Data\ScheduledPayment>
     */
    public function calculate(): Collection
    {
        return $this->schedule->map(function (ScheduledPayment $payment) {
            $this->currentPeriod = $payment->period;

            return match (true) {
                $payment->period === 1 => $this->firstPayment($payment->date),
                $payment->period === $this->schedule->last()->period => $this->lastPayment($payment->date),
                default => $this->progressPayment($payment->date),
            };
        });
    }

    /**
     * @return array{\App\Calculators\StructuredPayments\Data\AdditionalPayment, \App\Nodifi\Money\Money}
     */
    protected function calculatePaymentAmounts(CarbonInterface $date): array
    {
        $additional = $this->additionalPaymentFor($date);

        $amount = match (true) {
            $additional?->plusRegularPayment === true => $this->balancedPayment->plus($additional->amount),
            $additional?->plusRegularPayment === false => $additional->amount->toRational(),
            default => $this->balancedPayment,
        };

        return [
            $additional ?: AdditionalPayment::none($this->currentPeriod, $date),
            $amount->toMoney(),
        ];
    }

    protected function additionalPaymentFor(CarbonInterface $date): ?AdditionalPayment
    {
        if ($additional = $this->additionalPayments->firstWhere('period', $this->currentPeriod)) {
            return $additional;
        }

        return null;
    }
}
