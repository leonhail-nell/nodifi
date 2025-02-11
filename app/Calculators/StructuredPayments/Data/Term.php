<?php

declare(strict_types=1);

namespace App\Calculators\StructuredPayments\Data;

use App\Calculators\StructuredPayments\Enums\PaymentFrequency;
use App\Nodifi\Enum\Values\PaymentTerm;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

final readonly class Term
{
    public CarbonInterface $endDate;

    public CarbonInterface $startDate;

    public function __construct(
        public int $periods,
        public CarbonInterface $settlementDate,
        public PaymentFrequency $frequency,
        public PaymentTerm $paymentTerm,
        public bool $isInclusive = false,
    ) {
        $this->startDate = $this->paymentTerm->isInArrears()
            ? $this->addPeriod($settlementDate)
            : $settlementDate;
        $this->endDate = $this->periods()->last() ?: $this->startDate;
    }

    public static function fromPeriods(
        CarbonInterface $settlementDate,
        int $periods,
        PaymentFrequency $frequency,
        PaymentTerm $paymentTerm = new PaymentTerm('In Arrears'),
        bool $isInclusive = false,
    ): static {
        return new self(
            periods: $periods,
            settlementDate: $settlementDate,
            frequency: $frequency,
            paymentTerm: $paymentTerm,
            isInclusive: $isInclusive,
        );
    }

    /**
     * @return \Illuminate\Support\Collection<int, \Carbon\CarbonInterface>
     */
    public function periods(): Collection
    {
        return once(fn () => tap(collect(), function (Collection $periods) {
            $period = $this->startDate;
            $count = $this->isInclusive ? $this->periods + 1 : $this->periods;

            for ($i = 1; $i <= $count; $i++) {
                $periods->push($period);

                $period = $this->addPeriod($period);
            }
        }));
    }

    private function addPeriod(CarbonInterface $period): CarbonInterface
    {
        return match ($this->frequency) {
            PaymentFrequency::Weekly => $period->addUTCUnit('week', 1),
            PaymentFrequency::Monthly => $period->addMonthNoOverflow(),
            PaymentFrequency::Fortnightly => $period->addUTCUnit('week', 2),
            PaymentFrequency::Quarterly => $period->addQuarterNoOverflow(),
            PaymentFrequency::HalfYearly => $period->addMonthsNoOverflow(6),
            PaymentFrequency::Annual => $period->addYearNoOverflow(),
            PaymentFrequency::Structured => $period->addMonthsNoOverflow(),
        };
    }
}
