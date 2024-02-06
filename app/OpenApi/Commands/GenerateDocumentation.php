<?php

declare(strict_types=1);

namespace App\OpenApi\Commands;

use App\OpenApi\Attributes\Operation;
use App\OpenApi\Values\RouteMetadata;
use App\OpenApi\Writers\OpenApiWriter;
use Illuminate\Console\Command;
use Illuminate\Routing\Route as RoutingRoute;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Factory;
use ReflectionClass;

class GenerateDocumentation extends Command
{
    private const STORAGE_PATH = 'docs/openapi.json';

    protected $signature = 'openapi:generate {api=default} {--tag=*}';

    protected $description = 'Generate OpenAPI documentation for Nodifi.';

    public function handle(OpenApiWriter $openApiWriter): int
    {
        $this->removeValidator();

        $config = config('openapi.'.$this->argument('api'));

        $output = $openApiWriter(
            $config['title'] ?? '',
            $config['description'] ?? '',
            $config['server'] ?? '',
            $config['auth'] ?? [],
            $this->getRoutes($config['route_regex'] ?? '')
        );

        Storage::put(self::STORAGE_PATH, json_encode($output, JSON_PRETTY_PRINT));

        $this->info(sprintf("OpenAPI documentation generated at '%s'.", Storage::path(self::STORAGE_PATH)));

        return self::SUCCESS;
    }

    /**
     * @return \Illuminate\Support\Collection<array-key, \App\OpenApi\Values\RouteMetadata>
     */
    private function getRoutes(string $routeRegex = ''): Collection
    {
        return collect(Route::getRoutes()->getRoutes())
            ->filter(fn ($route) => $this->routeHasRequiredData($route) && $this->routeIsOpenApiOperation($route))
            ->map(fn ($route) => RouteMetadata::fromRoute($route))
            ->filter(fn (RouteMetadata $route) => empty($tags = $this->option('tag')) || collect($tags)->contains($route->tag->name))
            ->filter(fn (RouteMetadata $route) => empty($routeRegex) || preg_match($routeRegex, $route->route->uri))
            ->values();
    }

    private function routeHasRequiredData(RoutingRoute $route): bool
    {
        return isset($route->action['uses']) && is_string($route->action['uses']);
    }

    private function routeIsOpenApiOperation(RoutingRoute $route): bool
    {
        if (Str::of($route->action['uses'])->contains('UnsignedSerializableClosure')) {
            return false;
        }

        [$class, $method] = explode('@', $route->action['uses']);

        $reflectionClass = new ReflectionClass($class);

        return collect($reflectionClass->getMethods())
            ->filter(fn ($reflectionMethod) => $reflectionMethod->getName() === $method
                && count($reflectionMethod->getAttributes(Operation::class)))
            ->isNotEmpty();
    }

    private function removeValidator(): void
    {
        // This command builds empty requests in the service container in order
        // to generate documentation schema for them. To do this, we need
        // the validators to pass even if the request is invalid. So,
        // here we replace the validator with a mocked one.
        app()->singleton('validator', function ($app) {
            return new class($app['translator'], $app) extends Factory
            {
                public function make(array $data, array $rules, array $messages = [], array $attributes = [])
                {
                    return parent::make($data, [], $messages, $attributes);
                }
            };
        });
    }
}
