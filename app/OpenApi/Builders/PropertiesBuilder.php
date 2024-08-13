<?php

declare(strict_types=1);

namespace App\OpenApi\Builders;

use App\OpenApi\Enums\PropertyType;
use App\OpenApi\SchemaResolvers\FormRequestSchemaResolver;
use App\OpenApi\SchemaResolvers\LaravelDataSchemaResolver;
use App\OpenApi\Values\Property;

class PropertiesBuilder
{
    private const SCHEMA_RESOLVERS = [
        LaravelDataSchemaResolver::class,
        FormRequestSchemaResolver::class,
    ];

    /** @var \App\OpenApi\Values\Property[] */
    private array $properties = [];

    private ?PropertyBuilder $propertyBuilder = null;

    public function query(string $name): PropertyBuilder
    {
        return $this
            ->saveCurrentProperty()
            ->newPropertyBuilder($name, PropertyType::Query);
    }

    public function header(string $name): PropertyBuilder
    {
        return $this
            ->saveCurrentProperty()
            ->newPropertyBuilder($name, PropertyType::Header);
    }

    public function url(string $name): PropertyBuilder
    {
        return $this
            ->saveCurrentProperty()
            ->newPropertyBuilder($name, PropertyType::Url);
    }

    public function body(string $name): PropertyBuilder
    {
        return $this
            ->saveCurrentProperty()
            ->newPropertyBuilder($name, PropertyType::Body);
    }

    public function property(Property $property)
    {
        $this->properties[] = $property;
    }

    /**
     * @param  class-string  $class
     */
    public function resolve(string $class): void
    {
        $this->saveCurrentProperty();

        foreach (self::SCHEMA_RESOLVERS as $resolverClass) {
            $resolver = new $resolverClass();

            if ($resolver->supports($class)) {
                array_push($this->properties, ...$resolver->resolve($class));
            }
        }
    }

    /**
     * @return \App\OpenApi\Values\Property[]
     */
    public function properties(): array
    {
        $this->saveCurrentProperty();

        return $this->properties;
    }

    private function saveCurrentProperty(): self
    {
        if (! is_null($this->propertyBuilder)) {
            $this->properties[] = $this->propertyBuilder->property();
            $this->propertyBuilder = null;
        }

        return $this;
    }

    private function newPropertyBuilder(string $name, PropertyType $type): PropertyBuilder
    {
        return tap(
            new PropertyBuilder($name, $type),
            fn ($builder) => $this->propertyBuilder = $builder
        );
    }
}
