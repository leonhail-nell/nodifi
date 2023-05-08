<?php

namespace Tests\Concerns;

use App\Tenant;
use Illuminate\Support\Facades\ParallelTesting;
use Tests\TenantDatabaseState;

trait CleansUpTenants
{
    protected function cleanupTenants(): void
    {
        if (ParallelTesting::token() !== false) {
            return;
        }

        Tenant::query()
            ->where(tenancy()->model()->getKeyName(), '<>', TenantDatabaseState::id())
            ->lazy()
            ->each->delete();
    }
}
