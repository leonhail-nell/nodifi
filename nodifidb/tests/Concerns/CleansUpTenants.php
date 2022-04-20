<?php

namespace Tests\Concerns;

use Illuminate\Support\Facades\Config;
use Stancl\Tenancy\Tenant;
use Tests\TenantDatabaseState;

trait CleansUpTenants
{
    protected function cleanupTenants(): void
    {
        Config::set([
            'tenancy.delete_database_after_tenant_deletion' => true,
            'tenancy.queue_database_deletion' => false,
        ]);

        tenancy()->all()->each(function (Tenant $tenant) {
            if ($tenant->id === TenantDatabaseState::UNIVERSAL_TENANT_ID) {
                return;
            }

            $tenant->delete();
        });
    }
}
