<?php

declare(strict_types=1);

namespace App\Calculators\StructuredPayments\Data\Input;

use App\Data\Data;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Date;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class ScheduledPayment extends Data
{
    public function __construct(
        public int $period,
        public CarbonInterface $date,
        public string $paymentAmount,
        public bool $plusRegularPayment,
    ) {}

    public static function fromArray(array $payment): static
    {
        $date = $payment['date'] ?? Date::today();

        return new static(
            period: (int) ($payment['period']),
            date: rescue(
                callback: fn () => Date::createFromFormat('d/m/Y', $date),
                rescue: fn () => Date::parse($date),
                report: false,
            ),
            paymentAmount: $payment['paymentAmount'] ?? '0.00',
            plusRegularPayment: (bool) ($payment['plusRegularPayment'] ?? ''),
        );
    }
}
