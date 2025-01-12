<?php

declare(strict_types=1);

namespace App\ApplicationForms\Feasibility\Controllers;

use App\ApplicationForms\Feasibility\Data\BusinessCalculatorData;
use App\ApplicationForms\Feasibility\Requests\GetBusinessCalculatorRequest;
use App\Calculators\Enums\CalculatorType;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;

class GetBusinessCalculatorController extends Controller
{
    public function __invoke(GetBusinessCalculatorRequest $request, Application $application)
    {
        return BusinessCalculatorData::collection(
            $application->businesses()
                ->whereHas(
                    'calculators',
                    fn ($query) => $query->whereNotIn('type', [CalculatorType::FinancialScorecard, CalculatorType::AmortisationCalculator])
                )
                ->orderBy('created_at', 'desc')
                ->paginate(
                    perPage: $request->rowsPerPage(),
                    page: $request->page()
                )
        );
    }
}
