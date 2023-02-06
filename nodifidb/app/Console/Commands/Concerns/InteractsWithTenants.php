<?php

namespace App\Console\Commands\Concerns;

use Stancl\Tenancy\Tenant;

trait InteractsWithTenants
{
    /**
     * @throws \Stancl\Tenancy\Exceptions\TenantCouldNotBeIdentifiedException
     */
    protected function askForTenant(string $question): Tenant
    {
        /** @var \Illuminate\Support\Collection $tenants */
        $tenants = tenancy()->all();

        $choice = $this->choice(
            $question,
            $tenants->pluck('data.name', 'data.id')->toArray()
        );

        return $tenants->firstWhere('data.id', $choice);
    }
}
