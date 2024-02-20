<?php

declare(strict_types=1);

namespace App\OpenApi\Writers;

use App\OpenApi\Concerns\InteractsWithSchemaClassStrings;
use App\OpenApi\Enums\PropertyType;
use App\OpenApi\Values\RouteMetadata;

class RequestBodyWriter
{
    use InteractsWithSchemaClassStrings;

    public function __construct(
        private SchemaWriter $schemaWriter,
    ) {
    }

    public function __invoke(RouteMetadata $route): array
    {
        if ($route->requests->isEmpty()) {
            return [];
        }

        $request = $route->requests->first();

        $method = strtolower($route->route->methods[0]);

        $schema = $this->getSchemaObject($request->schema, $method === 'get' ? PropertyType::Query : PropertyType::Body);

        if ($schema->bodyProperties()->isEmpty()) {
            return [];
        }

        return [
            'description' => $request->description,
            'content' => [
                $request->type => [
                    'schema' => $this->schemaWriter->__invoke(
                        schema: $schema,
                        withReferences: true
                    ),
                ],
            ],
        ];
    }
}
