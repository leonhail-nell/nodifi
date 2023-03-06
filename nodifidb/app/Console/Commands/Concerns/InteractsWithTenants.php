<?php

namespace App\Console\Commands\Concerns;

use App\Tenant;
use Stancl\Tenancy\Facades\Tenancy;

trait InteractsWithTenants
{
    /**
     * @throws \Stancl\Tenancy\Contracts\TenantCouldNotBeIdentifiedException
     */
    protected function askForTenant(string $question): Tenant
    {
        $tenants = Tenancy::model()->all();

        $choice = $this->choice(
            $question,
            $tenants->pluck('name', 'id')->toArray()
        );

        return $tenants->firstWhere('id', $choice);
    }
}
