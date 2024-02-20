<?php

namespace Tests\Concerns;

use App\Tenant;
use Tests\TenantDatabaseState;

trait CreatesTenants
{
    public function createTenant(
        array $data = [],
        ?string $domain = null,
        bool $createDatabase = false,
    ): Tenant {
        $tenant = with(Tenant::firstOrNew(array_merge([
            'id' => TenantDatabaseState::id(),
        ], $data)), function (Tenant $tenant) use ($domain, $createDatabase) {
            $tenant->name = 'Nodifi Testing Tenant';
            $tenant->setInternal('create_database', $createDatabase);
            $tenant->save();

            $tenant->domains()->delete();
            $tenant->domains()->firstOrCreate([
                'domain' => $domain ?: TenantDatabaseState::domain(),
            ]);

            return $tenant;
        });

        if (! $tenant->database()->manager()->databaseExists($tenant->database()->getName())) {
            $tenant->database()->manager()->createDatabase($tenant);
        }

        return $tenant;
    }
}
