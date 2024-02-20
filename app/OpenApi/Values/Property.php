<?php

declare(strict_types=1);

namespace App\OpenApi\Values;

use App\OpenApi\Enums\DataType;
use App\OpenApi\Enums\PropertyType;

readonly class Property
{
    public function __construct(
        public string $name,
        public DataType $dataType = DataType::String,
        public PropertyType $propertyType = PropertyType::Body,
        public string|int|float|bool|null $example = null,
        public bool $required = true,
        public bool $collection = false,
        public array $enum = [],
        public ?Schema $schema = null,
        public float|int|string|null $minimum = null,
        public float|int|string|null $maximum = null,
    ) {
    }

    public function example(): mixed
    {
        return (new ExampleValue($this))->value();
    }
}
