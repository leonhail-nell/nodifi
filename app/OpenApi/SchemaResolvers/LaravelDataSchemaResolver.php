<?php

declare(strict_types=1);

namespace App\OpenApi\SchemaResolvers;

use App\OpenApi\Builders\PropertyBuilder;
use App\OpenApi\Contracts\HasOpenApiSchema;
use App\OpenApi\Enums\PropertyType;
use App\OpenApi\Values\Property;
use ReflectionClass;
use ReflectionEnum;
use ReflectionNamedType;
use ReflectionProperty;
use Spatie\Enum\Enum;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\DataCollection;

class LaravelDataSchemaResolver
{
    /**
     * @param  class-string  $class
     */
    public function supports(string $class): bool
    {
        return is_a($class, Data::class, allow_string: true);
    }

    /**
     * @param  class-string  $class
     * @return \App\OpenApi\Values\Property[]
     */
    public function resolve(string $class): array
    {
        $reflectionClass = new ReflectionClass($class);

        return collect($reflectionClass->getProperties(ReflectionProperty::IS_PUBLIC))
            ->filter(fn (ReflectionProperty $property) => ! $property->isStatic() && $property->getType() instanceof ReflectionNamedType)
            ->map(fn (ReflectionProperty $property) => match (true) {
                $this->isPrimitiveProperty($property) => $this->resolvePrimitive($property),
                $this->isEnumProperty($property) => $this->resolveEnum($property),
                $this->isSpatieEnumProperty($property) => $this->resolveSpatieEnum($property),
                $this->isDataCollectionProperty($property) => $this->resolveDataCollection($property),
                $this->isClassProperty($property) => $this->resolveClass($property),
                default => null
            })
            ->filter(fn ($property) => $property)
            ->values()
            ->toArray();
    }

    private function isPrimitiveProperty(ReflectionProperty $property): bool
    {
        return $property->getType()->isBuiltin();
    }

    private function isEnumProperty(ReflectionProperty $property): bool
    {
        return (new ReflectionClass($property->getType()->getName()))->isEnum();
    }

    private function isSpatieEnumProperty(ReflectionProperty $property): bool
    {
        return is_a($property->getType()->getName(), Enum::class, true);
    }

    private function isDataCollectionProperty(ReflectionProperty $property): bool
    {
        return is_a($property->getType()->getName(), DataCollection::class, true);
    }

    private function isClassProperty(ReflectionProperty $property): bool
    {
        return is_a($property->getType()->getName(), HasOpenApiSchema::class, true);
    }

    private function resolvePrimitive(ReflectionProperty $property): Property
    {
        $type = $property->getType();
        $typeName = $type->getName();
        $name = $property->getName();

        $propertyBuilder = (new PropertyBuilder($name, PropertyType::Body))
            ->optional($type->allowsNull());

        match ($typeName) {
            'int' => $propertyBuilder->int(),
            'float' => $propertyBuilder->number(),
            'bool' => $propertyBuilder->bool(),
            'array' => $propertyBuilder->collection(),
            default => $propertyBuilder->string()
        };

        return $propertyBuilder->property();
    }

    private function resolveEnum(ReflectionProperty $property): ?Property
    {
        $type = $property->getType();
        $typeName = $type->getName();
        $name = $property->getName();

        $reflectionEnum = new ReflectionEnum($typeName);

        if (! $reflectionEnum->isBacked()) {
            return null;
        }

        $propertyBuilder = (new PropertyBuilder($name, PropertyType::Body))
            ->enum($typeName)
            ->optional($type->allowsNull());

        return $propertyBuilder->property();
    }

    private function resolveSpatieEnum(ReflectionProperty $property): Property
    {
        $type = $property->getType();
        $typeName = $type->getName();
        $name = $property->getName();

        $propertyBuilder = (new PropertyBuilder($name, PropertyType::Body))
            ->enum($typeName::toValues())
            ->optional($type->allowsNull());

        return $propertyBuilder->property();
    }

    private function resolveDataCollection(ReflectionProperty $property): Property
    {
        $type = $property->getType();
        $name = $property->getName();
        $of = $property->getAttributes(DataCollectionOf::class)[0];

        $propertyBuilder = (new PropertyBuilder($name, PropertyType::Body))
            ->collection()
            ->schema($of->newInstance()->class)
            ->optional($type->allowsNull());

        return $propertyBuilder->property();
    }

    private function resolveClass(ReflectionProperty $property): Property
    {
        $type = $property->getType();
        $typeName = $type->getName();
        $name = $property->getName();

        $propertyBuilder = (new PropertyBuilder($name, PropertyType::Body))
            ->schema($typeName)
            ->optional($type->allowsNull());

        return $propertyBuilder->property();
    }
}
