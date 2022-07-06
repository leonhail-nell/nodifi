<?php

namespace Tests;

use Stancl\Tenancy\Tenant;

class TenantDatabaseState
{
    public const UNIVERSAL_TENANT_ID = 'bd8115f0-0911-4b08-abe4-ffb4e880082c';

    public static bool $initialised = false;

    public static Tenant $tenant;
}
