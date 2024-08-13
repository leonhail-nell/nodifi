<?php

declare(strict_types=1);

namespace App\TypeScriptTransformer;

use App\TypeScriptTransformer\Writer as BaseWriter;
use Spatie\TypeScriptTransformer\Structures\TypesCollection;
use Spatie\TypeScriptTransformer\Writers\ModuleWriter;

class EnumWriter extends BaseWriter
{
    public function format(TypesCollection $collection): string
    {
        return (new ModuleWriter())->format($this->filterTypes(
            $collection,
            fn ($type) => $type instanceof AsConstTransformedType)
        );
    }

    public function replacesSymbolsWithFullyQualifiedIdentifiers(): bool
    {
        return false;
    }
}
