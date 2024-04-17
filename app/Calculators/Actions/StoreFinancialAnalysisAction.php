<?php

declare(strict_types=1);

namespace App\Calculators\Actions;

use App\Calculators\Enums\CalculatorType;
use App\Calculators\FinancialScorecard\Requests\StoreFinancialAnalysisRequest;
use App\Models\Application\Calculator;
use App\Models\Application\FinancialAnalysis;
use Illuminate\Validation\ValidationException;

class StoreFinancialAnalysisAction
{
    public function __invoke(
        StoreFinancialAnalysisRequest $request,
        Calculator $calculator,
    ): FinancialAnalysis {
        throw_if($calculator->analysis()->exists(), ValidationException::withMessages([
            'calculator' => 'The calculator already has associated financial analysis.',
        ]));

        throw_if($calculator->type !== CalculatorType::FinancialScorecard, ValidationException::withMessages([
            'calculator' => "Financial analysis is not valid for `{$calculator->type->value}` calculators.",
        ]));

        return $calculator->analysis()->create(
            $request->validated()
        );
    }
}
