<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecards\Actions;

use App\Calculators\Actions\DeleteCalculatorAction;
use App\Calculators\Events\ApplicationCalculatorWasUpdated;
use App\Models\Application\Business;
use App\Models\Application\Calculator;
use App\Models\Application\Person;

final readonly class RemoveEntityScorecard
{
    public function __construct(
        protected DeleteCalculatorAction $deleteCalculator,
    ) {}

    public function __invoke(Business|Person $entity): void
    {
        if (is_null($scorecard = $entity->calculators()
            ->financialScorecards()
            ->first()
        )) {
            return;
        }

        $this->handleConsolidatedScorecard($scorecard);
    }

    protected function handleConsolidatedScorecard(Calculator $scorecard): void
    {
        if (is_null($consolidatedGroup = $scorecard->parent()) || ! $consolidatedGroup->isAggregateRoot()) {
            return;
        }

        $consolidatedGroup->update([
            'aggregate_children' => collect($consolidatedGroup->aggregate_children)
                ->reject((fn ($id) => $id === $scorecard->id))
                ->values()
                ->all(),
        ]);

        ApplicationCalculatorWasUpdated::dispatch($consolidatedGroup);
    }
}
