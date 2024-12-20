<?php

declare(strict_types=1);

namespace App\View\Components\Calculators;

use App\Calculators\StructuredPayments\AmortisationCalculator;
use App\Calculators\StructuredPayments\Data\ScheduledPayment;
use App\Calculators\StructuredPayments\Enums\PaymentFrequency;
use App\Nodifi\Money\Money;
use App\View\Components\Calculators\Data\AmortisationFiscalYearRow;
use Carbon\CarbonInterface;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\View\Component;

class AmortisationScheduleTable extends Component
{
    public function __construct(
        private AmortisationCalculator $calculator,
    ) {}

    public function render(): View|Closure|string
    {
        return view('components.calculators.amortisation-schedule-table', [
            'showFiscalTotalRow' => $shouldShowTotals = $this->calculator->input->paymentFrequency !== PaymentFrequency::Annual,
            'fiscalSchedule' => $this->getFiscalYearRows(
                $this->calculator->schedule,
                $shouldShowTotals
            ),
            'totalAmountPayable' => Money::make(0)->add(...$this->calculator->schedule->map->amount)->toDollars(),
            'totalInterest' => Money::make(0)->add(...$this->calculator->schedule->map->interest)->toDollars(),
        ]);
    }

    /**
     * @param  \Illuminate\Support\Collection<array-key, \App\Calculators\StructuredPayments\Data\ScheduledPayment>  $schedule
     * @return \Illuminate\Support\Collection<array-key, \App\View\Components\Calculators\Data\AmortisationFiscalYearRow>
     */
    private function getFiscalYearRows(Collection $schedule, bool $shouldShowTotals): Collection
    {
        if ($shouldShowTotals) {
            return $schedule
                ->chunkWhile(
                    fn (ScheduledPayment $scheduledPayment, int $index, Collection $activeChunk) => $this->isSameAustralianFiscalYear($scheduledPayment->date, $activeChunk->last()?->date),
                )->map(fn (Collection $scheduledPaymentCollection, int $index) => AmortisationFiscalYearRow::fromScheduledPaymentCollection($scheduledPaymentCollection, ++$index));
        }

        return collect([
            AmortisationFiscalYearRow::fromScheduledPaymentCollection($schedule),
        ]);
    }

    private function isSameAustralianFiscalYear(CarbonInterface $currentDate, ?CarbonInterface $previousDate): bool
    {
        $isPreviousYear = $previousDate?->isSameYear($currentDate->subYear()) ?: false;

        return match (true) {
            is_null($previousDate) => true,
            $isPreviousYear && $currentDate->month < CarbonInterface::JULY => true,
            $previousDate->isSameYear($currentDate) && $currentDate->month < CarbonInterface::JULY && $previousDate->month < CarbonInterface::JULY => true,
            $previousDate->isSameYear($currentDate) && $currentDate->month >= CarbonInterface::JULY && $previousDate->month >= CarbonInterface::JULY => true,
            default => false,
        };
    }
}
