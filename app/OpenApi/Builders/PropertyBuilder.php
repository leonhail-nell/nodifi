<?php

declare(strict_types=1);

namespace App\OpenApi\Builders;

use App\OpenApi\Contracts\HasOpenApiSchema;
use App\OpenApi\Enums\DataType;
use App\OpenApi\Enums\PropertyType;
use App\OpenApi\Exceptions\OpenApiException;
use App\OpenApi\Values\Property;
use App\OpenApi\Values\Schema;
use Illuminate\Support\Facades\Date;
use ReflectionClass;
use ReflectionEnum;

class PropertyBuilder
{
    private DataType $dataType = DataType::String;

    private string|int|float|bool|null $example = null;

    private bool $required = true;

    private bool $collection = false;

    private array $enum = [];

    private ?Schema $schema = null;

    private string|int|float|null $minimum = null;

    private string|int|float|null $maximum = null;

    public function __construct(
        private string $name,
        private PropertyType $propertyType,
    ) {
    }

    public function schema(Schema|string $schema): self
    {
        throw_if(
            is_string($schema) && ! is_a($schema, HasOpenApiSchema::class, true),
            OpenApiException::invalidSchemaClass(is_string($schema) ? $schema : '')
        );

        $this->schema = is_string($schema) ? $schema::openApiSchema() : $schema;

        return $this;
    }

    public function fromProperty(Property $property)
    {
        $this->dataType = $property->dataType;
        $this->example = $property->example;
        $this->required = $property->required;
        $this->collection = $property->collection;
        $this->enum = $property->enum;
        $this->schema = $property->schema;
        $this->minimum = $property->minimum;
        $this->maximum = $property->maximum;

        return $this;
    }

    public function date(string $format = 'Y-m-d'): self
    {
        $this->dataType = DataType::Date;
        $this->example = Date::parse('1970-01-01')->format($format);

        return $this;
    }

    public function string(): self
    {
        $this->dataType = DataType::String;

        return $this;
    }

    public function int(): self
    {
        $this->dataType = DataType::Integer;

        return $this;
    }

    public function number(): self
    {
        $this->dataType = DataType::Number;

        return $this;
    }

    public function bool(): self
    {
        $this->dataType = DataType::Boolean;

        return $this;
    }

    /**
     * @param  class-string|string[]  $classOrCases
     */
    public function enum(string|array $classOrCases): self
    {
        if (is_string($classOrCases)) {
            $enum = (new ReflectionEnum((new ReflectionClass($classOrCases))->getName()));

            throw_unless(
                $backingType = $enum->getBackingType(),
                OpenApiException::enumIsNotBacked($classOrCases)
            );

            $this->dataType = $backingType->getName() === 'string' ? DataType::String : DataType::Integer;
            $this->enum = array_map(fn ($case) => $case->value, $classOrCases::cases());
        } else {
            $this->enum = $classOrCases;
        }

        return $this;
    }

    public function collection(bool $isCollection = true): self
    {
        $this->collection = $isCollection;

        return $this;
    }

    public function required(bool $isRequired = true): self
    {
        $this->required = $isRequired;

        return $this;
    }

    public function optional(bool $isOptional = true): self
    {
        $this->required = ! $isOptional;

        return $this;
    }

    public function example(string|int|float|bool $example): self
    {
        $this->example = $example;

        return $this;
    }

    public function min(string|int|float|null $min): self
    {
        $this->minimum = $min;

        return $this;
    }

    public function max(string|int|float|null $max): self
    {
        $this->maximum = $max;

        return $this;
    }

    public function property(): Property
    {
        return new Property(
            name: $this->name,
            dataType: $this->dataType,
            propertyType: $this->propertyType,
            example: $this->example,
            required: $this->required,
            collection: $this->collection,
            enum: $this->enum,
            schema: $this->schema,
            minimum: $this->minimum,
            maximum: $this->maximum
        );
    }
}
