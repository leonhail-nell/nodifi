<?php

declare(strict_types=1);

namespace App\OpenApi\Writers;

use App\OpenApi\Values\Schema;
use Illuminate\Support\Collection;

class SchemasWriter
{
    public function __construct(
        private SchemaWriter $schemaWriter,
    ) {
    }

    /**
     * @param  \Illuminate\Support\Collection<array-key, \App\OpenApi\Data\RouteData>  $routes
     */
    public function __invoke(Collection $routes): array
    {
        $routeSchemas = $routes
            ->flatMap(fn ($route) => $route->schemas())
            ->mapWithKeys(fn (Schema $schema) => [$schema->getName() => $this->schemaWriter->__invoke($schema)])
            ->toArray();

        $referencedSchemas = $routes
            ->flatMap(fn ($route) => $route->schemas())
            ->flatMap(fn (Schema $schema) => $schema->getReferencedSchemaClasses())
            ->filter(fn (Schema $schema) => ! $schema->isAnonymous())
            ->mapWithKeys(fn (Schema $schema) => [$schema->getName() => $this->schemaWriter->__invoke($schema)])
            ->toArray();

        return $routeSchemas + $referencedSchemas;
    }
}
