<?php

namespace Tests;

use Illuminate\Support\Facades\Config;
use Stancl\Tenancy\Tenant;
use Tenancy;
use TestingSeeder;

trait Tenanted
{
    protected Tenant $tenant;

    public function initialiseTenant(string $domain = 'testing.localhost')
    {
        Config::set([
            'tenancy.queue_database_creation' => false,
        ]);

        Tenancy::initialize(
            $this->tenant = Tenancy::create($domain)
        );

        $this->initialiseTenantDatabase();
    }

    public function destroyTenant()
    {
        $this->tenant->delete();

        Tenancy::end();
    }

    private function initialiseTenantDatabase(): void
    {
        $this->artisan('tenants:migrate', [
            '--tenants' => [$this->tenant->id],
            '--force' => true,
        ]);

        $this->artisan('tenants:seed', [
            '--tenants' => [$this->tenant->id],
            '--class' => 'DatabaseSeeder',
            '--force' => true,
        ]);

        $this->seed(TestingSeeder::class);
    }
}
