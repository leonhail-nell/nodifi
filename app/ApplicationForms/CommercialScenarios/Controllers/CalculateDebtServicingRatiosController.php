<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Controllers;

use App\ApplicationForms\CommercialScenarios\Actions\CalculateDebtServicingRatios;
use App\ApplicationForms\CommercialScenarios\Data\Responses\DebtServicingRatios\DebtServicingRatioOutput;
use App\ApplicationForms\CommercialScenarios\Requests\DebtServicingRatioRequest;
use App\ApplicationForms\Enums\ApiGroup;
use App\Enums\CommercialLending\DebtServicingMethod;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use App\Models\Application\Calculator;
use App\Models\Application\CommercialScenario;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Request;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class CalculateDebtServicingRatiosController extends Controller
{
    #[Operation('Get Debt Servicing Ratio Calculations')]
    #[Tag(ApiGroup::CommercialScenarios->value)]
    #[Request(DebtServicingRatioRequest::class)]
    #[Response(DebtServicingRatioOutput::class)]
    public function __invoke(
        CalculateDebtServicingRatios $calculateDebtServicingRatios,
        Application $application,
        CommercialScenario $commercialScenario,
        DebtServicingRatioRequest $request,
    ) {
        if (is_null($request->debtServicingMethod)) {
            return response(DebtServicingRatioOutput::from(
                $calculateDebtServicingRatios($commercialScenario, collect([]))
            ));
        }

        $calculators = DebtServicingMethod::from($request->debtServicingMethod) === DebtServicingMethod::ConsolidatedGroup
            ? Calculator::financialScorecards()
                ->forApplication($application)
                ->forConsolidatedGroup()
                ->latest()
                ->take(1)
                ->get()
            : Calculator::financialScorecards()
                ->forApplication($application)
                ->forBusinesses(...$request->input('debtServicingBusinesses', []))
                ->get()
                ->filter->isForBusiness();

        return response(
            DebtServicingRatioOutput::from(
                $calculateDebtServicingRatios($commercialScenario, $calculators->map->input)
            )
        );
    }
}
