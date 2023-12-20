<?php

declare(strict_types=1);

namespace App\OpenApi\Writers;

use App\OpenApi\Values\Property;
use App\OpenApi\Values\Schema;

class SchemaWriter
{
    public function __invoke(Property|Schema $schema, bool $withReferences = false): array
    {
        if ($schema instanceof Property) {
            return $this->writePrimitiveSchema($schema, $withReferences);
        }

        return $this->writeModelSchema($schema, $withReferences);
    }

    public function writeReferenceSchema(Schema $schema): array
    {
        return [
            '$ref' => $schema->getOpenApiComponentRef(),
        ];
    }

    private function writeModelSchema(Schema $schema, bool $withReferences = false): array
    {
        if ($schema->bodyProperties()->isEmpty()) {
            return [];
        }

        if ((! $schema->isAnonymous()) && $withReferences) {
            return $this->writeReferenceSchema($schema);
        }

        return [
            'type' => 'object',
            'properties' => $schema
                ->bodyProperties()
                ->mapWithKeys(fn ($property) => [$property->name => $this->writePrimitiveSchema($property, true)])
                ->toArray(),
            'required' => $schema
                ->bodyProperties()
                ->filter(fn (Property $property) => $property->required)
                ->map(fn ($property) => $property->name)
                ->values()
                ->toArray(),
            'example' => $schema
                ->bodyProperties()
                ->mapWithKeys(fn ($property) => [$property->name => $property->example()])
                ->toArray(),
        ];

    }

    private function writePrimitiveSchema(Property $property, bool $withReferences = false): array
    {
        $spec = [
            'type' => $property->dataType->value,
        ];

        if (! is_null($property->minimum)) {
            $spec['minimum'] = $property->minimum;
        }

        if (! is_null($property->maximum)) {
            $spec['maximum'] = $property->maximum;
        }

        if ($property->enum) {
            $spec['enum'] = $property->enum;
        }

        if ($property->schema) {
            $spec = $this->writeModelSchema(
                schema: $property->schema,
                withReferences: $withReferences
            );
        }

        if ($property->collection) {
            $spec = [
                'type' => 'array',
                'items' => $spec,
            ];
        }

        return $spec;
    }
}
