<?php

declare(strict_types=1);

namespace App\Calculators\Data\FinancialAnalysis;

use App\Calculators\FinancialScorecards\Concerns\ValidatesConsecutiveYears;
use App\Calculators\FinancialScorecards\Data\FinancialAnalysisData;
use App\Calculators\FinancialScorecards\Data\Profitability;
use App\Data\Data;
use App\Models\Application\FinancialAnalysis;
use Illuminate\Support\Collection;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class ProfitabilityData extends Data
{
    use ValidatesConsecutiveYears;

    /**
     * @param  \Illuminate\Support\Collection<\App\Calculators\FinancialScorecards\Enums\ProfitabilityChart>  $charts
     * @param  \Spatie\LaravelData\Attributes\DataCollectionOf<\App\Calculators\FinancialScorecards\Data\Profitability>  $data
     */
    public function __construct(
        public Collection $charts,
        public string $comments,
        #[DataCollectionOf(Profitability::class)]
        public DataCollection $data,
        public bool $canGenerateCommentary,
    ) {}

    public static function fromFinancialAnalysis(
        FinancialAnalysis $analysis,
        FinancialAnalysisData $data,
    ): self {
        /** @var Collection<int, \App\Calculators\FinancialScorecards\Enums\ProfitabilityChart> $charts */
        $charts = $analysis->profitability_charts ?: collect();
        $periods = $analysis->calculator?->input->periods->toCollection()->reject->isBlank() ?? collect();

        return new self(
            charts: $charts,
            comments: $analysis->profitability_comments ?: '',
            data: Profitability::collect($data->profitabilities->toCollection()->sortByDesc('year')->values(), DataCollection::class),
            canGenerateCommentary: self::hasMinimumConsecutiveYears($periods, requiredConsecutive: 2),
        );
    }
}
