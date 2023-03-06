<?php

namespace Tests\Concerns;

use Tests\TenantDatabaseState;

trait CleansUpTenants
{
    protected function cleanupTenants(): void
    {
        tenancy()
            ->model()
            ->where(tenancy()->model()->getKeyName(), '<>', TenantDatabaseState::UNIVERSAL_TENANT_ID)
            ->lazy()
            ->each->delete();
    }
}
