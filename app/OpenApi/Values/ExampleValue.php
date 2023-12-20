<?php

declare(strict_types=1);

namespace App\OpenApi\Values;

use App\OpenApi\Enums\DataType;
use Illuminate\Support\Str;

readonly class ExampleValue
{
    public function __construct(
        private Property $property,
    ) {
    }

    public function value(): mixed
    {
        if (! is_null($this->property->example)) {
            return $this->arrayIfCollection($this->property->example);
        }

        if ($this->property->enum) {
            return $this->arrayIfCollection($this->property->enum[0]);
        }

        if ($this->property->schema) {
            return $this->arrayIfCollection($this->property->schema
                ->allProperties()
                ->mapWithKeys(fn ($property) => [$property->name => $property->example()])
                ->toArray()
            );
        }

        if ($this->property->dataType->isPrimitiveType()) {
            return $this->arrayIfCollection(match ($this->property->dataType) {
                DataType::String => $this->generateString(),
                DataType::Integer => $this->generateInteger(),
                DataType::Number => $this->generateFloat(),
                DataType::Boolean => $this->generateBoolean(),
            });
        }

        return null;
    }

    private function arrayIfCollection(mixed $value): mixed
    {
        return $this->property->collection ? [$value] : $value;
    }

    private function generateInteger(): int
    {
        $min = intval($this->property->minimum ?: 0);
        $max = intval($this->property->maximum ?: $min + 12);

        return intval($min + (($max - $min) / 2));
    }

    private function generateFloat(): float
    {
        $min = intval($this->property->minimum ?: 0);
        $max = intval($this->property->maximum ?: $min + 12);

        return (float) ($min + ($max - $min + 0.5) / 2);
    }

    private function generateString(): string
    {
        $lorem = 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.';

        return trim(Str::take($lorem, intval($this->property->minimum) ?: intval($this->property->maximum) ?: 11));
    }

    private function generateBoolean(): bool
    {
        return true;
    }
}
