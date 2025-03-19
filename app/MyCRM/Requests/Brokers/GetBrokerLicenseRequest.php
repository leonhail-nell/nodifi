<?php

declare(strict_types=1);

namespace App\MyCRM\Requests\Brokers;

use App\MyCRM\Request;
use Illuminate\Support\Facades\Cache;
use Saloon\CachePlugin\Contracts\Cacheable;
use Saloon\CachePlugin\Contracts\Driver;
use Saloon\CachePlugin\Drivers\LaravelCacheDriver;
use Saloon\CachePlugin\Traits\HasCaching;
use Saloon\Enums\Method;
use Saloon\Http\PendingRequest;

class GetBrokerLicenseRequest extends Request implements Cacheable
{
    use HasCaching;

    protected Method $method = Method::GET;

    public function __construct(private int $brokerId) {}

    public function cacheExpiryInSeconds(): int
    {
        return 300;
    }

    public function resolveCacheDriver(): Driver
    {
        return new LaravelCacheDriver(Cache::store());
    }

    public function resolveEndpoint(): string
    {
        return "/credit-license/acl/broker/{$this->brokerId}";
    }

    protected function cacheKey(PendingRequest $pendingRequest): ?string
    {
        return 'credit-license-'.$this->brokerId;
    }
}
