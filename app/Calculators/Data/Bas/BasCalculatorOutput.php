<?php

declare(strict_types=1);

namespace App\Calculators\Data\Bas;

use App\Data\Data;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;

class BasCalculatorOutput extends Data
{
    public function __construct(
        #[DataCollectionOf(QuarterlyTotals::class)]
        public DataCollection $quarterlyTotals,
        public Totals $totals,
    ) {
    }
}
