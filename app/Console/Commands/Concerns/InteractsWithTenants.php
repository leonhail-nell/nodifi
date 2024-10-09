<?php

namespace App\Console\Commands\Concerns;

use App\Tenant;
use Stancl\Tenancy\Facades\Tenancy;

use function Laravel\Prompts\select;

trait InteractsWithTenants
{
    /**
     * @throws \Stancl\Tenancy\Contracts\TenantCouldNotBeIdentifiedException
     */
    protected function askForTenant(string $question, ?string $default = null): Tenant
    {
        /** @var \Illuminate\Support\Collection<Tenant> $tenants */
        $tenants = Tenancy::model()->all();

        $choice = select(
            $question,
            $tenants->pluck('name', 'id')->toArray(),
            default: $default
        );

        return $tenants->firstWhere('id', $choice);
    }
}
