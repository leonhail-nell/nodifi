<?php

declare(strict_types=1);

namespace App\TypeScriptTransformer;

use ReflectionClass;
use Spatie\TypeScriptTransformer\Structures\MissingSymbolsCollection;
use Spatie\TypeScriptTransformer\Structures\TransformedType;

class AsConstTransformedType extends TransformedType
{
    public static function make(
        ReflectionClass $class,
        string $name,
        string $transformed,
        ?MissingSymbolsCollection $missingSymbols = null,
        bool $inline = false,
        string $keyword = 'type',
        bool $trailingSemicolon = true,
    ): self {
        return new static(
            $class,
            $name,
            $transformed,
            $missingSymbols ?? new MissingSymbolsCollection(),
            $inline,
            $keyword,
            $trailingSemicolon
        );
    }

    public function toString(): string
    {
        $const = sprintf(
            'const %s = {%s} as const',
            $this->name,
            $this->transformed
        );

        $keyOf = sprintf(
            'export type KeyOf%s = keyof typeof %s',
            $this->name,
            $this->name,
        );

        $typeOf = sprintf(
            'export type TypeOf%s = (typeof %s)[KeyOf%s]',
            $this->name,
            $this->name,
            $this->name,
        );

        return $this->formatTypes($const, $keyOf, $typeOf).PHP_EOL;
    }

    private function formatTypes(string ...$types)
    {
        return collect($types)
            ->map(fn (string $type) => implode('', [$type, ($this->trailingSemicolon ? ';' : '')]))
            ->implode(PHP_EOL);
    }

    public function getTypeScriptName($fullyQualified = true): string
    {
        return sprintf('import("./enums").TypeOf%s', $this->name);
    }
}
