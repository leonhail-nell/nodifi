<?php

namespace App\Console\Commands;

use App\Jobs\HydrateFlexConfig;
use App\Tenant;
use Illuminate\Console\Command;

class HydrateTenantFlows extends Command
{
    protected $signature = 'tenants:hydrate-flows';

    protected $description = 'Hydrate flow configuration for all tenants.';

    public function handle(): void
    {
        Tenant::all()
            ->each(function (Tenant $tenant) {
                $this->info("Dispatching job to hydrate flex config for tenant `{$tenant->id}` ({$tenant->name})");

                HydrateFlexConfig::dispatch($tenant);
            });
    }
}
