<?php

namespace App;

use Illuminate\Support\Arr;
use Stancl\Tenancy\Contracts\TenantWithDatabase;
use Stancl\Tenancy\Database\Concerns\HasDatabase;
use Stancl\Tenancy\Database\Concerns\HasDomains;
use Stancl\Tenancy\Database\Models\Tenant as BaseTenant;

/**
 * @property  string|null  $name
 * @property  string|null  $tenant_key
 */
class Tenant extends BaseTenant implements TenantWithDatabase
{
    use HasDatabase;
    use HasDomains;

    /**
     * @param  string|string[]  $domains
     */
    public function addDomains(array|string $domains): self
    {
        $domains = $this->domains()->createMany(array_map(fn (string $domain) => [
            'domain' => $domain,
        ], Arr::wrap($domains)));

        $this->setRelation('domains', $domains);

        return $this;
    }

    public function clearDomains(): self
    {
        $this->domains()->delete();

        $this->setRelation('domains', []);

        return $this;
    }
}
