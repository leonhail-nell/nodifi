<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Controllers;

use App\ApplicationForms\CommercialScenarios\Actions\CalculateDebtServicingRatios;
use App\ApplicationForms\CommercialScenarios\Data\Responses\DebtServicingRatios\DebtServicingRatioOutput;
use App\ApplicationForms\CommercialScenarios\Requests\DebtServicingRatioRequest;
use App\Enums\CommercialLending\DebtServicingMethod;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Calculator;
use App\Models\Application\CommercialScenario;
use App\Models\Application\Person;
use App\Nodifi\Support\PartTree\PartTree;

final readonly class CalculateDebtServicingRatiosController
{
    public function __invoke(
        DebtServicingRatioRequest $request,
        Application $application,
        CommercialScenario $commercialScenario,
        CalculateDebtServicingRatios $calculateDebtServicingRatios,
    ) {
        $selectedScorecards = $request->collect('debtServicingScorecards')->isNotEmpty()
            ? Calculator::whereIn(
                'id',
                $request->input('debtServicingScorecards', []),
            )->get()
            : PartTree::make($application)
                ->entities()
                ->filter(fn ($entity) => $entity instanceof Business || $entity instanceof Person)
                ->map->financialScorecard()
                ->filter()
                ->values();

        if ($application->loan?->hasConsolidatedGroup()
            && $request->enum('debtServicingMethod', DebtServicingMethod::class) === DebtServicingMethod::ConsolidatedGroup
        ) {
            $selectedScorecards = collect(Calculator::financialScorecards()
                ->forApplication($application)
                ->forConsolidatedGroup()
                ->latest()
                ->take(1)
                ->get()
            );
        }

        return response()->json(
            DebtServicingRatioOutput::fromDebtServicingRatios(
                $calculateDebtServicingRatios->__invoke(scenario: $commercialScenario, scorecards: $selectedScorecards->map->input)
            )
        );
    }
}
