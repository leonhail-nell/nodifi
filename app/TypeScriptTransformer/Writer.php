<?php

declare(strict_types=1);

namespace App\TypeScriptTransformer;

use Spatie\TypeScriptTransformer\Structures\TypesCollection;
use Spatie\TypeScriptTransformer\Writers\Writer as WriterInterface;

abstract class Writer implements WriterInterface
{
    abstract public function format(TypesCollection $collection): string;

    abstract public function replacesSymbolsWithFullyQualifiedIdentifiers(): bool;

    protected function filterTypes(TypesCollection $collection, callable $fn): TypesCollection
    {
        return collect($collection)
            ->sort(fn ($a, $b) => strcmp($a->name, $b->name))
            ->filter($fn)
            ->reduce(
                fn ($acc, $value, $key) => tap($acc, fn ($acc) => $acc[$key] = $value),
                TypesCollection::create()
            );
    }
}
