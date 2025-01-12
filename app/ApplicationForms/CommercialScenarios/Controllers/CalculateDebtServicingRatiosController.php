<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Controllers;

use App\ApplicationForms\CommercialScenarios\Actions\CalculateDebtServicingRatios;
use App\ApplicationForms\CommercialScenarios\Data\Responses\DebtServicingRatios\DebtServicingRatioOutput;
use App\ApplicationForms\CommercialScenarios\Requests\DebtServicingRatioRequest;
use App\Enums\CommercialLending\DebtServicingMethod;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use App\Models\Application\Calculator;
use App\Models\Application\CommercialScenario;
use App\Nodifi\Support\PartTree\PartTree;

class CalculateDebtServicingRatiosController extends Controller
{
    public function __invoke(
        CalculateDebtServicingRatios $calculateDebtServicingRatios,
        Application $application,
        CommercialScenario $commercialScenario,
        DebtServicingRatioRequest $request,
    ) {
        $selectedBusinesses = $request->input('debtServicingBusinesses')
            ?: PartTree::make($application)->businesses()->pluck('id');

        $calculators = PartTree::make($application)->hasConsolidatedGroup()
            && $request->enum('debtServicingMethod', DebtServicingMethod::class) === DebtServicingMethod::ConsolidatedGroup
            ? Calculator::financialScorecards()
                ->forApplication($application)
                ->forConsolidatedGroup()
                ->latest()
                ->take(1)
                ->get()
            : Calculator::financialScorecards()
                ->forApplication($application)
                ->forBusinesses(...$selectedBusinesses)
                ->get()
                ->filter->isForBusiness();

        return response(
            DebtServicingRatioOutput::from(
                $calculateDebtServicingRatios($commercialScenario, $calculators->map->input)
            )
        );
    }
}
