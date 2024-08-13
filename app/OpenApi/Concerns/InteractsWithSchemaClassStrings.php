<?php

declare(strict_types=1);

namespace App\OpenApi\Concerns;

use App\OpenApi\Builders\PropertyBuilder;
use App\OpenApi\Contracts\HasOpenApiSchema;
use App\OpenApi\Enums\PropertyType;
use App\OpenApi\Exceptions\OpenApiException;
use App\OpenApi\Values\Schema;
use Illuminate\Support\Collection;

trait InteractsWithSchemaClassStrings
{
    /**
     * @param  class-string|array  $schema
     */
    protected function getSchemaObject(array|string $schema, PropertyType $propertyType = PropertyType::Body): Schema
    {
        if (is_string($schema)) {
            return $schema::openApiSchema();
        }

        return new Schema($this->getPropertiesCollection($schema, $propertyType));
    }

    protected function getPropertiesCollection(array $schema, PropertyType $propertyType = PropertyType::Body): Collection
    {
        return collect($schema)
            ->map(function ($property, $name) use ($propertyType) {
                $isCollection = is_array($property) && array_is_list($property);
                $property = $isCollection ? $property[0] ?? '' : $property;

                if (is_array($property) && ! array_is_list($property)) {
                    return (new PropertyBuilder($name, $propertyType))
                        ->collection($isCollection)
                        ->schema(new Schema($this->getPropertiesCollection($property)))
                        ->property();
                }

                if (is_a($property, HasOpenApiSchema::class, true)) {
                    return (new PropertyBuilder($name, $propertyType))
                        ->collection($isCollection)
                        ->schema($property::openApiSchema())
                        ->property();
                }

                if (is_string($property)) {
                    return (new PropertyBuilder($name, $propertyType))
                        ->collection($isCollection)
                        ->example((string) $property)
                        ->property();
                }

                if (is_int($property)) {
                    return (new PropertyBuilder($name, $propertyType))
                        ->int()
                        ->collection($isCollection)
                        ->example($property)
                        ->property();
                }

                if (is_float($property) || is_float($property)) {
                    return (new PropertyBuilder($name, $propertyType))
                        ->number()
                        ->collection($isCollection)
                        ->example($property)
                        ->property();
                }

                if (is_bool($property)) {
                    return (new PropertyBuilder($name, $propertyType))
                        ->bool()
                        ->collection($isCollection)
                        ->example($property)
                        ->property();
                }

                throw OpenApiException::unsupportedTypeInSchema($name);
            })
            ->values();
    }

    /**
     * @param  class-string|array|mixed  $schema
     */
    protected function getReferencedSchemas(mixed $schema, $schemas = []): array
    {
        if (is_string($schema) && is_a($schema, HasOpenApiSchema::class, true)) {
            return [...$schemas, $schema::openApiSchema()];
        }

        if (is_array($schema)) {
            return array_reduce($schema, fn ($acc, $value) => $this->getReferencedSchemas($value, $acc), $schemas);
        }

        return $schemas;
    }
}
