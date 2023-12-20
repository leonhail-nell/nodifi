<?php

declare(strict_types=1);

namespace App\OpenApi\Values;

use App\OpenApi\Enums\PropertyType;
use Illuminate\Support\Collection;

readonly class Schema
{
    public function __construct(
        private Collection $properties,
        private string $name = '',
    ) {
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function isAnonymous(): bool
    {
        return $this->name === '';
    }

    public function getOpenApiComponentRef(): string
    {
        return "#/components/schemas/{$this->getName()}";
    }

    /**
     * @param \Illuminate\Support\Collection<array-key, \App\OpenApi\Values\Schema>
     */
    public function getReferencedSchemaClasses(): Collection
    {
        return $this->properties
            ->filter(fn ($property) => $property->schema)
            ->map(fn ($property) => $property->schema)
            ->values();
    }

    /**
     * @param \Illuminate\Support\Collection<array-key, \App\OpenApi\Values\Property>
     */
    public function allProperties(): Collection
    {
        return $this->properties;
    }

    /**
     * @param \Illuminate\Support\Collection<array-key, \App\OpenApi\Values\Property>
     */
    public function bodyProperties(): Collection
    {
        return $this->properties
            ->filter(fn ($property) => $property->propertyType === PropertyType::Body)
            ->values();
    }

    /**
     * @param \Illuminate\Support\Collection<array-key, \App\OpenApi\Values\Property>
     */
    public function withoutBodyProperties(): Collection
    {
        return $this->properties
            ->filter(fn ($property) => $property->propertyType !== PropertyType::Body)
            ->values();
    }
}
