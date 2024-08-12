<?php

declare(strict_types=1);

namespace App\Calculators\StructuredPayments\Data;

use App\Data\Data;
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
}
