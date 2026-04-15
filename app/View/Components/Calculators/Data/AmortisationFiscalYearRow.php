<?php

declare(strict_types=1);

namespace App\View\Components\Calculators\Data;

use App\Calculators\StructuredPayments\Data\ScheduledPayment;
use App\Nodifi\Money\Money;
use Illuminate\Support\Collection;

final readonly class AmortisationFiscalYearRow
{
    public function __construct(
        public string $fiscalPeriod,
        public string $totalPayments,
        public string $totalInterest,
        public Collection $scheduledPaymentRows,
    ) {}

    /**
     * @param  Collection<array-key, ScheduledPayment>  $scheduledPaymentCollection
     */
    public static function fromScheduledPaymentCollection(Collection $scheduledPaymentCollection, int $fiscalPeriod = 1): self
    {
        return new self(
            sprintf('Financial Year %d Total', $fiscalPeriod),
            Money::make(0)->add(...$scheduledPaymentCollection->map->amount)->toDollars(),
            Money::make(0)->add(...$scheduledPaymentCollection->map->interest)->toDollars(),
            $scheduledPaymentCollection->map(AmortisationScheduledPaymentRow::fromScheduledPayment(...)),
        );
    }
}
