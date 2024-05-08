<?php

declare(strict_types=1);

namespace App\Calculators\BusinessActivityStatements\Data;

use App\Data\Data;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class BasCalculatorOutput extends Data
{
    public function __construct(
        #[DataCollectionOf(QuarterlyTotals::class)]
        public DataCollection $quarterlyTotals,
        public Totals $totals,
    ) {
    }
}
