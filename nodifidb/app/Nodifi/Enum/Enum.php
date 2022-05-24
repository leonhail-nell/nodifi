<?php

namespace App\Nodifi\Enum;

use BadMethodCallException;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Spatie\Enum\Enum as BaseEnum;

abstract class Enum extends BaseEnum
{
    private static array $definitionCache = [];

    abstract protected static function source(): string;

    abstract protected static function definitions(): Collection;

    public function __construct($value)
    {
        if (is_object($value) && method_exists($value, '__toString')) {
            $value = (string) $value;
        }

        $definition = $this->findDefinition($value);

        if (is_null($definition)) {
            $enumClass = static::class;

            throw new BadMethodCallException("There's no value {$value} defined for enum {$enumClass}, consider adding it in the Kinds lookup.");
        }

        $this->value = $definition->value;
        $this->label = $definition->label;
    }

    /**
     * @return string[]
     * @psalm-return array<string|int, string>
     */
    public static function toArray(): array
    {
        $array = [];

        foreach (static::resolveDefinition() as $definition) {
            $array[$definition->value] = $definition->label;
        }

        return $array;
    }

    /**
     * @return \Spatie\Enum\EnumDefinition[]
     */
    private static function resolveDefinition(): array
    {
        $className = static::class;

        if (static::$definitionCache[$className] ?? null) {
            return static::$definitionCache[$className];
        }

        $definition = static::definitions()
            ->mapWithKeys(function ($name, $id) {
                $methodName = Str::camel(str_replace(['-', '/', ',', "'", '(', ')'], '', $name));

                return [$methodName => new EnumDefinition($methodName, $id, $name)];
            })
            ->all();

        return static::$definitionCache[$className] ??= $definition;
    }

    private function findDefinition($input): ?EnumDefinition
    {
        foreach (static::resolveDefinition() as $definition) {
            if ($definition->equals($input)) {
                return $definition;
            }
        }

        return null;
    }
}
