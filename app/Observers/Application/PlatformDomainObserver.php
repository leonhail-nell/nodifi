<?php

declare(strict_types=1);

namespace App\Observers\Application;

use App\Models\Application\PlatformDomain;
use Illuminate\Container\Attributes\Config;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;

class PlatformDomainObserver
{
    public function __construct(
        #[Config('app.introducer_portal_domains')] protected array $introducerPortalDomains,
        #[Config('app.customer_portal_domains')] protected array $customerPortalDomains,
    ) {}

    public function creating(PlatformDomain $model)
    {
        if (is_null($root = $this->identifyDomainRoot($model))) {
            return;
        }

        // If a domain hasn't been set, and the group slug is blank, the domain would be .<customer_domain>.tld
        if (blank($model->domain) && blank($model->group?->slug)) {
            return false;
        }

        $domain = $model->domain ?? "{$model->group?->slug}.{$root}";

        if ($model->newQuery()->where('domain', $domain)->exists()) {
            Log::warning('Attempted to create a new platform domain with an existing domain', [
                'domain' => $domain,
                'group' => $model->group ?: 'N/A',
                'platform' => $model->platform->name,
            ]);

            return false;
        }

        $model->domain = $domain;
    }

    private function identifyDomainRoot(PlatformDomain $model): ?string
    {
        return match (true) {
            $model->platform->isIntroducer() => trim(Arr::first($this->introducerPortalDomains)),
            $model->platform->isCustomerPortal() => trim(Arr::first($this->customerPortalDomains)),
            default => null,
        };
    }
}
