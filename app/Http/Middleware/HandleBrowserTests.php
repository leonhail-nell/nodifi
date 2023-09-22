<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Providers\DuskServiceProvider;
use App\Tenant;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;
use Tests\TenantDatabaseState;

class HandleBrowserTests
{
    public function handle(Request $request, Closure $next): Response
    {
        if (App::environment(DuskServiceProvider::DUSK_ENVIRONMENT) && Tenant::find(TenantDatabaseState::UNIVERSAL_TENANT_ID)) {
            // No matter what domain we hit we want to test with the universal testing tenant. This
            // is because in many environments the tests will be running on http://localhost
            // and the tenant will not be initialised by domain.
            tenancy()->initialize(TenantDatabaseState::UNIVERSAL_TENANT_ID);
        }

        return $next($request);
    }
}
