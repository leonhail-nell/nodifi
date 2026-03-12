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
     * Converts single-level tuples into categorical data with a single series.
     *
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

    /**
     * Converts nested tuples into categorical data format with multiple
     * data series.
     *
     * @param  array<array{0: string, 1: array<array{0: string, 1: float}>}>  $tuples
     */
    public static function fromNestedTuples(array $tuples): self
    {
        $collection = collect($tuples);

        $categories = $collection
            ->map(fn ($tuple) => $tuple[0])
            ->unique()
            ->values();

        $labels = $collection
            ->flatMap(fn ($tuple) => collect($tuple[1])->map(fn ($inner) => $inner[0]))
            ->unique()
            ->values();

        $series = $labels->map(function ($label) use ($categories, $collection) {
            $data = $categories
                ->map(fn ($category) => $collection->first(fn ($tuple) => $tuple[0] === $category))
                ->map(fn ($outerTuple) => collect($outerTuple[1] ?? []))
                ->map(fn ($innerTuples) => (float) ($innerTuples->firstWhere(fn ($tuple) => $tuple[0] === $label)[1] ?? 0))
                ->values();

            return new CategoricalSeriesData(
                label: $label,
                values: $data->all(),
                total: $data->sum(),
            );
        });

        return new self(
            categories: $categories->all(),
            series: $series->all(),
        );
    }
}
