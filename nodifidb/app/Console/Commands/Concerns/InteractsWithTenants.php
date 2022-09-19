<?php

namespace App\Console\Commands\Concerns;

use Illuminate\Support\Collection;
use Stancl\Tenancy\Tenant;

trait InteractsWithTenants
{
    /**
     * @throws \Stancl\Tenancy\Exceptions\TenantCouldNotBeIdentifiedException
     */
    protected function askForTenant(string $question): Tenant
    {
        return tenancy()->find($this->choice(
            $question,
            $this->lookupTenants()->pluck('data.name', 'data.id')->toArray()
        ));
    }

    /**
     * @return \Illuminate\Support\Collection<\Stancl\Tenancy\Tenant>
     */
    protected function lookupTenants(): Collection
    {
        static $tenants;

        if (! $tenants) {
            $tenants = tenancy()->all();
        }

        return $tenants;
    }
}
