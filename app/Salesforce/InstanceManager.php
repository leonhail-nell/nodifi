<?php

declare(strict_types=1);

namespace App\Salesforce;

use App\Salesforce\Enums\CacheKey;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Date;
use InvalidArgumentException;
use myoutdeskllc\SalesforcePhp\Connectors\SalesforceApiConnector;
use myoutdeskllc\SalesforcePhp\SalesforceApi;
use RuntimeException;

class InstanceManager
{
    /** @var array<string, \myoutdeskllc\SalesforcePhp\SalesforceApi> */
    private array $instances = [];

    public function __construct(
        private Application $app,
    ) {}

    public function instance(?string $name = null): SalesforceApi
    {
        $name ??= $this->getDefaultInstance();

        if (! isset($this->instances[$name])) {
            $this->instances[$name] = $this->makeInstance($name);
        }

        return $this->instances[$name];
    }

    public function getDefaultInstance(): string
    {
        return $this->app['config']['services.salesforce.default'];
    }

    public function make(array $config): SalesforceApi
    {
        $salesforce = new SalesforceApi(...array_filter([
            $config['url'],
            $config['version'] ?? null,
        ]));

        if ($credentials = $this->app['cache']->get($config['cache_key'])) {
            ['token' => $token, 'instance_url' => $instanceUrl] = Crypt::decrypt($credentials);

            $salesforce->setConnector(new SalesforceApiConnector());
            $salesforce->restoreAccessToken($token);
            $salesforce->setInstanceUrl($instanceUrl);
        } else {
            $token = $salesforce->login(
                $config['username'],
                $config['password'],
                $config['client_id'],
                $config['client_secret'],
            );

            $this->app['cache']->put($config['cache_key'], Crypt::encrypt([
                'token' => $token,
                'instance_url' => $salesforce->getInstanceUrl(),
            ]), Date::now()->addMinutes(55));
        }

        return $salesforce;
    }

    protected function makeInstance(string $name): SalesforceApi
    {
        $config = $this->configuration($name);

        return $this->make($config);
    }

    protected function configuration(string $name): array
    {
        $instances = $this->app['config']['services.salesforce.instances'];

        $config = Arr::get($instances, $name);

        if (is_null($config)) {
            throw new InvalidArgumentException("Salesforce instance [{$name}] not configured.");
        }

        $this->ensureValidConfig($config);

        $config = Arr::add($config, 'instance', $name);
        $config = Arr::add($config, 'cache_key', CacheKey::forInstance($config['instance'])->value);

        return $config;
    }

    /**
     * @throws \RuntimeException
     */
    protected function ensureValidConfig(array $config): bool
    {
        $missing = match (true) {
            blank($config['url'] ?? '') => 'url',
            blank($config['username'] ?? '') => 'username',
            blank($config['password'] ?? '') => 'password',
            blank($config['client_id'] ?? '') => 'client_id',
            blank($config['client_secret'] ?? '') => 'client_secret',
            default => null,
        };

        if (filled($missing)) {
            throw new RuntimeException("Invalid Salesforce instance configuration. Missing {$missing}.");
        }

        return true;
    }
}
