<?php

namespace App\Providers;

use App\Tenant;
use Database\Seeders\Quotes\QuotesSystemSeeder;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\ParallelTesting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use PHPUnit\Framework\TestCase;
use Tests\TenantDatabaseState;
use Tests\TenantedTestCase;

class ParallelTestingProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Migrate the central database connection, before the parallel process split occurs.
        ParallelTesting::setUpProcess(function (int $token) {
            foreach (['central', 'quotes'] as $name) {
                $database = "test_{$name}_test_{$token}";

                DB::purge($name);

                Schema::dropDatabaseIfExists($database);
                Schema::createDatabase($database);

                config()->set("database.connections.{$name}.database", $database);

                DB::reconnect($name);
            }

            Artisan::call('migrate:fresh', [
                '--database' => 'quotes',
                '--path' => 'database/migrations/quotes',
                '--seed' => true,
                '--seeder' => QuotesSystemSeeder::class,
            ]);

            // The 'app' connection should connect to the tokenised tenant
            DB::purge('app');
            config()->set('database.connections.app.database', "test_tenant_{$token}");
            DB::reconnect('app');
        });

        // Migrate the tokenised databases.
        ParallelTesting::setUpTestDatabase(function (string $database, int $token) {
            Artisan::call('migrate');
        });

        // Setup the default tenant for each individual test.
        ParallelTesting::setUpTestCase(function (int $token, TestCase $testCase) {
            // We need to account for something in the multi-tenancy package
            // changing the central database back to the configured value.
            DB::purge();

            // Make sure we're pointing to the tokenised quotes database
            DB::purge('quotes');
            DB::purge('app');

            config()->set('database.connections.central.database', "test_central_test_{$token}");
            config()->set('database.connections.quotes.database', "test_quotes_test_{$token}");
            config()->set('database.connections.app.database', "test_tenant_{$token}");

            DB::reconnect();
            DB::reconnect('quotes');
            DB::reconnect('app');

            config()->set('app.app_tenant_id', "tenant_{$token}");

            // If this isn't a tenanted test case, don't do crazy things on the central table.
            if (! $testCase instanceof TenantedTestCase) {
                return;
            }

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
