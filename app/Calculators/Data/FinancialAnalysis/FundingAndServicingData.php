<?php

declare(strict_types=1);

namespace App\Calculators\Data\FinancialAnalysis;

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
    /**
     * @param  \Illuminate\Support\Collection<\App\Calculators\FinancialScorecards\Enums\FundingAndServicingChart>  $charts
     * @param  \Spatie\LaravelData\Attributes\DataCollectionOf<\App\Calculators\FinancialScorecards\Data\ServicingRatios>  $data
     */
    public function __construct(
        public Collection $charts,
        public string $comments,
        #[DataCollectionOf(ServicingRatios::class)]
        public DataCollection $data,
    ) {}

    public static function fromFinancialAnalysis(
        FinancialAnalysis $analysis,
    ): static {
        return new static(
            charts: $analysis->funding_and_servicing_charts ?: collect(),
            comments: $analysis->funding_and_servicing_comments ?: '',
            data: ServicingRatios::collect($analysis->calculator->input->periods->toCollection()->sortByDesc('year')->values(), DataCollection::class),
        );
    }
}
