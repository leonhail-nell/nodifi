<?php

namespace App\Console\Commands;

use App\Jobs\HydrateFlexConfig;
use Illuminate\Console\Command;

class HydrateTenantFlows extends Command
{
    protected $signature = 'app:hydrate-flows';

    protected $description = 'Hydrate flow configurations.';

    public function handle(): void
    {
        $this->info('Dispatching job to hydrate flex config');

        HydrateFlexConfig::dispatch();
    }
}
