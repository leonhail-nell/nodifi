<?php

declare(strict_types=1);

namespace App\TypeScriptTransformer;

use Illuminate\Support\Str;
use ReflectionClass;
use ReflectionEnum;
use ReflectionEnumBackedCase;
use Spatie\Enum\Enum;
use Spatie\TypeScriptTransformer\Structures\TransformedType;
use Spatie\TypeScriptTransformer\Transformers\Transformer;

class AsConstEnumTransformer implements Transformer
{
    public function transform(ReflectionClass $class, string $name): ?TransformedType
    {
        if ($class->isSubclassOf(Enum::class)) {
            return $this->transformSpatieEnum($class);
        }

        if (method_exists($class, 'isEnum') && $class->isEnum()) {
            return $this->transformNativeEnum($class);
        }

        return null;
    }

    private function transformSpatieEnum(ReflectionClass $class): AsConstTransformedType
    {
        /** @var \Spatie\Enum\Enum $enum */
        $enum = $class->getName();

        $members = $enum::toArray();

        $options = array_map(
            fn ($key, $value) => sprintf("'%s': '%s'", $this->formatKey($value), $key),
            array_keys($members),
            array_values($members)
        );

        return AsConstTransformedType::make(
            $class,
            $this->formatName($class),
            implode(', ', $options)
        );
    }

    private function transformNativeEnum(ReflectionClass $class): ?AsConstTransformedType
    {
        $enum = (new ReflectionEnum($class->getName()));

        if (! $enum->isBacked()) {
            return null;
        }

        $options = array_map(
            fn (ReflectionEnumBackedCase $case) => sprintf("'%s': '%s'", $this->formatKey($case->getBackingValue()), $case->getName()),
            $enum->getCases(),
        );

        return AsConstTransformedType::make(
            $class,
            $this->formatName($class),
            implode(', ', $options)
        );
    }

    private function formatKey(string $name): string
    {
        return Str::of($name)
            ->replace(['-', '/', ',', "'", '(', ')', '.', '>', '&'], '')
            ->ucwords(' ')
            ->replace(' ', '')
            ->toString();
    }

    private function formatName(ReflectionClass $class): string
    {
        return Str::of($class->getName())
            ->replace('\\', '')
            ->after('App')
            ->toString();
    }
}
