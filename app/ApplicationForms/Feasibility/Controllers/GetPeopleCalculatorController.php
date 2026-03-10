<?php

declare(strict_types=1);

namespace App\ApplicationForms\Feasibility\Controllers;

use App\ApplicationForms\Feasibility\Data\PersonCalculatorData;
use App\ApplicationForms\Feasibility\Requests\GetPeopleCalculatorRequest;
use App\Calculators\Enums\CalculatorType;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use Spatie\LaravelData\PaginatedDataCollection;

class GetPeopleCalculatorController extends Controller
{
    public function __invoke(GetPeopleCalculatorRequest $request, Application $application)
    {
        return PersonCalculatorData::collect(
            $application->people()
                ->whereHas(
                    'calculators',
                    fn ($query) => $query->whereNotIn('type', [CalculatorType::FinancialScorecard, CalculatorType::AmortisationCalculator])
                )
                ->orderBy('created_at', 'desc')
                ->paginate(
                    perPage: $request->rowsPerPage(),
                    page: $request->page()
                ),
            PaginatedDataCollection::class
        );
    }
}
