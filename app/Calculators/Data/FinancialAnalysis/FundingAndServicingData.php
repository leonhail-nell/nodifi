<?php

declare(strict_types=1);

namespace App\Calculators\Data\FinancialAnalysis;

use App\Calculators\FinancialScorecards\Concerns\ValidatesConsecutiveYears;
use App\Calculators\FinancialScorecards\Data\ServicingRatios;
use App\Data\Data;
use App\Models\Application\FinancialAnalysis;
use Illuminate\Support\Collection;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class FundingAndServicingData extends Data
{
    use ValidatesConsecutiveYears;

    /**
     * @param  \Illuminate\Support\Collection<\App\Calculators\FinancialScorecards\Enums\FundingAndServicingChart>  $charts
     * @param  \Spatie\LaravelData\Attributes\DataCollectionOf<\App\Calculators\FinancialScorecards\Data\ServicingRatios>  $data
     */
    public function __construct(
        public Collection $charts,
        public string $comments,
        #[DataCollectionOf(ServicingRatios::class)]
        public DataCollection $data,
        public bool $canGenerateCommentary,
    ) {}

    public static function fromFinancialAnalysis(
        FinancialAnalysis $analysis,
    ): self {
        $periods = $analysis->calculator->input->periods->toCollection();

        /** @var Collection<int, \App\Calculators\FinancialScorecards\Enums\FundingAndServicingChart> $charts */
        $charts = $analysis->funding_and_servicing_charts ?: collect();

        return new self(
            charts: $charts,
            comments: $analysis->funding_and_servicing_comments ?: '',
            data: ServicingRatios::collect($periods->sortByDesc('year')->values(), DataCollection::class),
            canGenerateCommentary: self::hasMinimumConsecutiveYears($periods->reject->isBlank(), requiredConsecutive: 2),
        );
    }
}
