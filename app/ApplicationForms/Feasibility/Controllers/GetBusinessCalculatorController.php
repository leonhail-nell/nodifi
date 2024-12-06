<?php

declare(strict_types=1);

namespace App\ApplicationForms\Feasibility\Controllers;

use App\ApplicationForms\Feasibility\Data\BusinessCalculatorData;
use App\ApplicationForms\Feasibility\Requests\GetBusinessCalculatorRequest;
use App\Calculators\Enums\CalculatorType;
use App\Enums\ApiGroup;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Request;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class GetBusinessCalculatorController extends Controller
{
    #[Operation('Get Feasibility')]
    #[Tag(ApiGroup::ApplicationFormsFeasibility->value)]
    #[Request(GetBusinessCalculatorRequest::class)]
    #[Response(BusinessCalculatorData::class, isCollection: true, isPaginated: true)]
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
