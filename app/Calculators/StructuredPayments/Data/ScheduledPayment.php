<?php

declare(strict_types=1);

namespace App\Calculators\StructuredPayments\Data;

use App\Data\Data;
use App\Models\Application\AmortisationSchedule;
use App\Nodifi\Money\Money;
use Carbon\CarbonInterface;
use Spatie\LaravelData\Attributes\WithTransformer;
use Spatie\LaravelData\Transformers\DateTimeInterfaceTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class ScheduledPayment extends Data
{
    public AdditionalPayment $additionalPayment;

    public function __construct(
        public int $period,
        #[WithTransformer(DateTimeInterfaceTransformer::class, format: 'd/m/Y')]
        public CarbonInterface $date,
        public Money $remainingPrincipal = new Money(0),
        public Money $principal = new Money(0),
        public Money $interest = new Money(0),
        public Money $runningBalance = new Money(0),
        public Money $amount = new Money(0),
        ?AdditionalPayment $additionalPayment = null,
    ) {
        $this->additionalPayment = $additionalPayment ?: AdditionalPayment::none($period, $date);
    }

    public static function fromAmortisationSchedule(AmortisationSchedule $schedule): static
    {
        return new self(
            period: $schedule->period,
            date: $schedule->payment_date,
            remainingPrincipal: Money::make($schedule->remaining_principal),
            principal: Money::make($schedule->principal),
            interest: Money::make($schedule->interest),
            runningBalance: Money::make($schedule->running_balance),
            amount: Money::make($schedule->amount),
            additionalPayment: new AdditionalPayment(
                period: $schedule->period,
                date: $schedule->payment_date,
                amount: Money::make($schedule->additional_payment_amount),
                plusRegularPayment: (bool) $schedule->additional_payment_includes_regular,
            )
        );
    }

    public function toModel(): AmortisationSchedule
    {
        return AmortisationSchedule::make([
            'payment_date' => $this->date,
            'period' => $this->period,
            'principal' => $this->principal->toFloat(),
            'interest' => $this->interest->toFloat(),
            'remaining_principal' => $this->remainingPrincipal->toFloat(),
            'running_balance' => $this->runningBalance->toFloat(),
            'amount' => $this->amount->toFloat(),
            'additional_payment_amount' => $this->additionalPayment->amount->toFloat(),
            'additional_payment_includes_regular' => $this->additionalPayment->plusRegularPayment,
        ]);
    }
}
