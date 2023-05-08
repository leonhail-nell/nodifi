<?php

namespace App\Providers;

use App\Tenant;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\ParallelTesting;
use Illuminate\Support\ServiceProvider;
use PHPUnit\Framework\TestCase;
use Tests\TenantDatabaseState;
use Tests\TenantedTestCase;

class ParallelTestingProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Migrate the central database connection, before the parallel process split occurs.
        ParallelTesting::setUpProcess(function () {
            Artisan::call('migrate');
        });

        // Migrate the tokenised central database.
        ParallelTesting::setUpTestDatabase(function (string $database, int $token) {
            Artisan::call('migrate');
        });

        // Setup the default tenant for each individual test.
        ParallelTesting::setUpTestCase(function (int $token, TestCase $testCase) {
            // We need to account for something in the multi-tenancy package
            // changing the central database back to the configured value.
            DB::purge();

            config()->set('database.connections.central.database', "test_central_test_{$token}");

            DB::reconnect();

            // If this isn't a tenanted test case, don't do crazy things on the central table.
            if (! $testCase instanceof TenantedTestCase) {
                return;
            }

            DB::beginTransaction();

            $tenant = Tenant::firstOrCreate([
                'id' => TenantDatabaseState::id(),
            ]);
            $tenant->update([
                'name' => 'Nodifi Testing Tenant',
            ]);

            $tenant->domains()->firstOrCreate([
                'domain' => TenantDatabaseState::domain(),
            ]);
        });

        ParallelTesting::tearDownTestCase(function (int $token, TestCase $testCase) {
            // If this isn't a tenanted test case, don't do crazy things on the central table.
            if (! $testCase instanceof TenantedTestCase) {
                return;
            }
        });
    }
}
