<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecards\Controllers;

use App\Calculators\Actions\UpdateFinancialAnalysisAction;
use App\Calculators\Data\FinancialAnalysisData;
use App\Calculators\FinancialScorecards\Requests\ShowFinancialAnalysisRequest;
use App\Calculators\FinancialScorecards\Requests\UpdateFinancialAnalysisRequest;
use App\Enums\ApiGroup;
use App\Models\Application as Models;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Request;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class FinancialAnalysisController
{
    #[Operation('Show Financial Analysis')]
    #[Tag(ApiGroup::Tools->value)]
    #[Request(ShowFinancialAnalysisRequest::class)]
    #[Response(FinancialAnalysisData::class)]
    public function show(
        ShowFinancialAnalysisRequest $request,
        Models\Application $application,
        Models\Calculator $calculator,
    ) {
        return FinancialAnalysisData::from($calculator->analysis);
    }

    #[Operation('Update Financial Analysis')]
    #[Tag(ApiGroup::Tools->value)]
    #[Request(UpdateFinancialAnalysisRequest::class)]
    #[Response(FinancialAnalysisData::class)]
    public function update(
        UpdateFinancialAnalysisRequest $request,
        UpdateFinancialAnalysisAction $action,
        Models\Application $application,
        Models\Calculator $calculator,
    ) {
        return FinancialAnalysisData::from(
            $action($request, $calculator->analysis)
        );
    }
}
