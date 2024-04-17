<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Calculators;

use App\Calculators\Actions\StoreFinancialAnalysisAction;
use App\Calculators\Actions\UpdateFinancialAnalysisAction;
use App\Calculators\Data\FinancialAnalysisData;
use App\Calculators\FinancialScorecard\Requests\ShowFinancialAnalysisRequest;
use App\Calculators\FinancialScorecard\Requests\StoreFinancialAnalysisRequest;
use App\Calculators\FinancialScorecard\Requests\UpdateFinancialAnalysisRequest;
use App\Models\Application\Calculator;
use App\Models\Application\FinancialAnalysis;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Request;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;
use Illuminate\Http;

class FinancialAnalysisController
{
    #[Operation('Show Financial Analysis')]
    #[Tag('Calculators')]
    #[Request(ShowFinancialAnalysisRequest::class)]
    #[Response(FinancialAnalysisData::class)]
    public function show(
        ShowFinancialAnalysisRequest $request,
        Calculator $calculator,
        FinancialAnalysis $analysis,
    ) {
        $this->ensureAnalysisRelated($calculator, $analysis);

        return FinancialAnalysisData::from($analysis);
    }

    #[Operation('Store Financial Analysis')]
    #[Tag('Calculators')]
    #[Request(StoreFinancialAnalysisRequest::class)]
    #[Response(FinancialAnalysisData::class)]
    public function create(
        StoreFinancialAnalysisAction $action,
        StoreFinancialAnalysisRequest $request,
        Calculator $calculator,
    ) {
        return FinancialAnalysisData::from(
            $action($request, $calculator),
        );
    }

    #[Operation('Update Financial Analysis')]
    #[Tag('Calculators')]
    #[Request(UpdateFinancialAnalysisRequest::class)]
    #[Response(FinancialAnalysisData::class)]
    public function update(
        UpdateFinancialAnalysisAction $action,
        UpdateFinancialAnalysisRequest $request,
        Calculator $calculator,
        FinancialAnalysis $analysis,
    ) {
        $this->ensureAnalysisRelated($calculator, $analysis);

        return FinancialAnalysisData::from(
            $action($request, $analysis)
        );
    }

    private function ensureAnalysisRelated(Calculator $calculator, FinancialAnalysis $analysis): void
    {
        abort_unless($calculator->is($analysis->calculator), code: Http\Response::HTTP_NOT_FOUND);
    }
}
