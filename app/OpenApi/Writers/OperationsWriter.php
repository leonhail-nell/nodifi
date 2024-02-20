<?php

declare(strict_types=1);

namespace App\OpenApi\Writers;

use App\OpenApi\Values\RouteMetadata;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class OperationsWriter
{
    public function __construct(
        private ParametersWriter $parametersWriter,
        private RequestBodyWriter $requestBodyWriter,
        private ResponsesWriter $responsesWriter,
    ) {
    }

    /**
     * @param  \Illuminate\Support\Collection<array-key, \App\OpenApi\Values\RouteMetadata>  $routes
     */
    public function __invoke(Collection $routes, string $defaultTag = 'Untagged Operations'): array
    {
        return $routes->reduce(function ($acc, RouteMetadata $route) use ($defaultTag) {
            $key = Str::startsWith($route->route->uri, '/') ? $route->route->uri() : "/{$route->route->uri()}";

            $method = strtolower($route->route->methods[0]);

            $operation = [
                'summary' => $route->operation->name,
                'operationId' => $this->resolveOperationId($route),
                'description' => $route->operation->description,
                'parameters' => $this->parametersWriter->__invoke($route),
                'requestBody' => $this->requestBodyWriter->__invoke($route),
                'responses' => $this->responsesWriter->__invoke($route),
                'tags' => [$route->tag?->name ?: $defaultTag],
            ];

            if ($route->authentication) {
                $operation['security'] = [
                    $route->authentication->name => $route->authentication->scopes,
                ];
            }

            data_set($acc, "{$key}.{$method}", $operation);

            return $acc;
        }, []);
    }

    private function resolveOperationId(RouteMetadata $route): string
    {
        return data_get(
            $route,
            'route.action.as',
            "{$route->class->getName()}@{$route->method->getName()}"
        );
    }
}
