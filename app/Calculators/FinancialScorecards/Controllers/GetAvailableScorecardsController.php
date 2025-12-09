<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecards\Controllers;

use App\Calculators\FinancialScorecards\Data\Responses\ScorecardData;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Person;
use App\Nodifi\Support\PartTree\PartTree;

final readonly class GetAvailableScorecardsController
{
    public function __invoke(
        Application $application,
    ) {
        return PartTree::make($application)
            ->entities()
            ->filter(fn ($entity) => $entity instanceof Business || $entity instanceof Person)
            ->map->financialScorecard()
            ->filter()
            ->map(ScorecardData::fromCalculator(...))
            ->sortBy('entityName')
            ->values();
    }
}
