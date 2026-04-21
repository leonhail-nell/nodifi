<?php

namespace App\Nodifi\Enum;

use App\Casts\SpatieEnumCast;
use BadMethodCallException;
use Illuminate\Contracts\Database\Eloquent\Castable;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Spatie\Enum\Enum as BaseEnum;

abstract class Enum extends BaseEnum implements Castable
{
    private static array $definitionCache = [];

    public function __construct($value)
    {
        if (is_object($value) && method_exists($value, '__toString')) {
            $value = (string) $value;
        }

        $definition = $this->findDefinition($value);

        if (is_null($definition)) {
            $enumClass = static::class;

            throw new BadMethodCallException("There's no value {$value} defined for enum {$enumClass}.");
        }

        $this->value = $definition->value;
        $this->label = $definition->label;
    }

    /**
     * @param  array<int, mixed>  $arguments
     */
    public static function castUsing(array $arguments): CastsAttributes
    {
        return new SpatieEnumCast(static::class);
    }

    /**
     * @return array<string|int, string>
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
     * @return EnumDefinition[]
     */
    private static function resolveDefinition(): array
    {
        $className = static::class;

        if (static::$definitionCache[$className] ?? null) {
            return static::$definitionCache[$className];
        }

        $definition = static::definitions()
            ->mapWithKeys(function ($name, $id) {
                $methodName = Str::camel(str_replace(['-', '/', ',', "'", '(', ')', '.', '>', '&'], '', $name));

                return [$methodName => new EnumDefinition($methodName, $id, $name)];
            })
            ->all();

        return static::$definitionCache[$className] ??= $definition;
    }

    abstract protected static function source(): string;

    abstract protected static function definitions(): Collection;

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
