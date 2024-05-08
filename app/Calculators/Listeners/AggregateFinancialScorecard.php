<?php

declare(strict_types=1);

namespace App\Calculators\Listeners;

use App\Calculators\Events\ApplicationCalculatorWasCreated;
use App\Calculators\Events\ApplicationCalculatorWasUpdated;
use App\Calculators\Events\FinancialScorecardWasAggregated;
use App\Calculators\FinancialScorecards\Data\Scorecard;
use App\Models\Application\Calculator;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Collection;
use Illuminate\Support\Traits\Conditionable;

class AggregateFinancialScorecard implements ShouldQueue
{
    use Conditionable;
    use Queueable;

    protected ?Calculator $calculator;

    public function handle(ApplicationCalculatorWasCreated|ApplicationCalculatorWasUpdated $event): void
    {
        $this->calculator = match (true) {
            $event instanceof ApplicationCalculatorWasCreated => $event->calculator,
            // When an aggregate root is updated, we assume it is to update aggregate children
            $event instanceof ApplicationCalculatorWasUpdated && $event->calculator->isAggregateRoot() => $event->calculator,
            default => $event->calculator->parent(),
        };

        $this->when($this->calculator?->shouldAggregate(), function () {
            $this->calculator->update([
                'input' => $this->childScorecards()->reduce(
                    fn (Scorecard $carry, ?Scorecard $child) => $carry->aggregate($child ?: Scorecard::blank()),
                    // Use the existing scorecard input as root aggregate, else use a blank one
                    $this->calculator->input ?: Scorecard::blank()
                ),
            ]);

            FinancialScorecardWasAggregated::dispatch($this->calculator);
        });
    }

    /**
     * @return \Illuminate\Support\Collection<\App\Models\Application\Calculator>
     */
    private function childScorecards(): Collection
    {
        return Calculator::query()
            ->whereIn('id', $this->calculator->aggregate_children)
            ->financialScorecards()
            ->pluck('input');
    }
}
