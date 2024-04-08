<?php

declare(strict_types=1);

namespace App\Data\Transformers;

use Spatie\LaravelData\Support\DataProperty;
use Spatie\LaravelData\Transformers\Transformer;

class IterableTransformer implements Transformer
{
    public function transform(DataProperty $property, mixed $value): mixed
    {
        if (! is_iterable($value)) {
            return [];
        }

        $transformers = collect(config('data.transformers'));

        return collect($value)
            ->map(function ($item) use ($transformers, $property) {
                $transformer = $transformers->first(fn ($_, $class) => $item instanceof $class);

                return filled($transformer)
                    ? app($transformer)->transform($property, $item)
                    : null;
            })
            ->filter(fn ($item) => filled($item))
            ->values()
            ->toArray();
    }
}
