<?php

declare(strict_types=1);

namespace App\Gateways;

use App\Gateways\Contracts\MockHandlerInterface;
use Illuminate\Support\ServiceProvider;
use Saloon\Config;
use Saloon\Enums\PipeOrder;

class MockGatewayServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->registerMockHandlers();
    }

    private function registerMockHandlers(): void
    {
        collect(config('mock-gateways.integrations', []))
            ->filter(fn (array $config) => $config['enabled'] ?? false)
            ->each(function (array $config, string $integrationName) {
                /** @var array{'enabled': bool, 'log_requests'?: bool, 'strict_mode'?: bool, 'handlers'?: array<class-string<\App\Gateways\Contracts\MockHandlerInterface>>}  $config */
                $this->registerHandlersForIntegration($integrationName, $config);
            });
    }

    /**
     * Register mock handlers for a specific integration.
     *
     * @param  array{'enabled': bool, 'log_requests'?: bool, 'strict_mode'?: bool, 'handlers'?: array<class-string<\App\Gateways\Contracts\MockHandlerInterface>>}  $config  The integration configuration array
     */
    private function registerHandlersForIntegration(string $integrationName, array $config): void
    {
        collect($config['handlers'] ?? [])
            ->filter(fn (string $handler) => class_exists($handler) && in_array(MockHandlerInterface::class, class_implements($handler)))
            ->map(fn (string $handler) => [
                'handler' => $handler,
                'name' => $this->getHandlerName($handler),
            ])
            // Remove duplicates within this integration first
            ->unique('name')
            // Check if pipe already exists in the global middleware
            ->reject(fn (array $handler) => collect(Config::globalMiddleware()->getRequestPipeline()->getPipes())
                ->pluck('name')
                ->contains($handler['name'])
            )
            ->each(function (array $handlerData) use ($integrationName, $config) {
                $handlerInstance = app($handlerData['handler']);

                Config::globalMiddleware()->onRequest(
                    $handlerInstance,
                    $handlerData['name'],
                    PipeOrder::FIRST
                );

                if ($config['log_requests'] ?? false) {
                    $this->app['log']->info('Registered mock Saloon handler for {integration}', [
                        'integration' => $integrationName,
                        'handler' => $handlerData['handler'],
                    ]);
                }
            });
    }

    private function getHandlerName(string $handlerClass): string
    {
        return 'mock_gateway_'.str_replace('\\', '_', strtolower($handlerClass));
    }
}
