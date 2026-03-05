<?php

declare(strict_types=1);

namespace App\Data\Charts;

use App\Data\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class CategoricalData extends Data
{
    public function __construct(
        /** @var \App\Data\Charts\CategoricalSeriesData[] $series */
        public array $series,
        /** @var string[] $categories */
        public array $categories,
    ) {}

    /**
     * @param  iterable<array{0: string, 1: float}>  $tuples
     */
    public static function fromTuples(iterable $tuples): self
    {
        return new self(
            categories: collect($tuples)
                ->map(fn ($tuple) => $tuple[0])
                ->values()
                ->all(),
            series: [
                new CategoricalSeriesData(
                    values: collect($tuples)
                        ->map(fn ($tuple) => $tuple[1])
                        ->values()
                        ->all(),
                    total: collect($tuples)
                        ->map(fn ($tuple) => $tuple[1])
                        ->sum(),
                ),
            ],
        );
    }
}
