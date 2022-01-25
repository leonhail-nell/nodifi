<?php

namespace Tests;

use Illuminate\Support\Facades\Config;
use Stancl\Tenancy\Tenant;

trait CleansUpTenants
{
    public function cleanupTenants(): void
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
