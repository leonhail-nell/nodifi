<?php

declare(strict_types=1);

namespace App\OpenApi\Writers;

use App\OpenApi\Attributes\Request;
use App\OpenApi\Concerns\InteractsWithSchemaClassStrings;
use App\OpenApi\Enums\PropertyType;
use App\OpenApi\Values\Property;
use App\OpenApi\Values\RouteMetadata;
use Illuminate\Support\Str;

class ParametersWriter
{
    use InteractsWithSchemaClassStrings;

    public function __construct(
        private SchemaWriter $schemaWriter,
    ) {
    }

    public function __invoke(RouteMetadata $route): array
    {
        $request = $route->requests->first();

        if (! $request) {
            return $this->writeUrlParameters($route);
        }

        $method = strtolower($route->route->methods[0]);

        return $this->writeUrlParameters($route)
            + $this->writeRequestParameters($method, $request);
    }

    private function writeUrlParameters(RouteMetadata $route): array
    {
        $urlParameters = Str::matchAll('/{[a-zA-Z0-9?]*}/', $route->route->uri());

        return $urlParameters
            ->map(fn ($parameter) => [
                'name' => trim($parameter, '{}?'),
                'in' => PropertyType::Url,
                'description' => '',
                'required' => ! Str::contains($parameter, '?'),
                'example' => '',
                'schema' => [
                    'type' => 'string',
                ],
            ])->toArray();
    }

    private function writeRequestParameters(string $method, Request $request): array
    {
        return $this
            ->getSchemaObject($request->schema, $method === 'get' ? PropertyType::Query : PropertyType::Body)
            ->withoutBodyProperties()
            ->map(function (Property $parameter) {
                return [
                    'name' => $parameter->name,
                    'in' => $parameter->propertyType->value,
                    'description' => '',
                    'required' => $parameter->required,
                    'example' => $parameter->example(),
                    'schema' => $this->schemaWriter->__invoke(
                        schema: $parameter,
                        withReferences: true
                    ),
                ];
            })
            ->toArray();
    }
}
