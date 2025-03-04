<?php

declare(strict_types=1);

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

final class ResetParallel extends Command
{
    protected $signature = 'test:reset-parallel';

    protected $description = 'Resets test databases when performing parallel testing';

    public function handle(): int
    {
        if (! app()->runningUnitTests()) {
            $this->error('Unable to run this command on any other environment but `testing`.');

            return Command::FAILURE;
        }

        $this->dropCentralTestDatabases();
        $this->dropTenantTestDatabases();
        $this->dropQuotesTestDatabases();
        $this->recreateCentralTestDatabase();

        return Command::SUCCESS;
    }

    private function dropCentralTestDatabases(): void
    {
        $databases = DB::select("SHOW DATABASES LIKE 'test_central_test_%'");

        foreach ($databases as $database) {
            $name = $database->{'Database (test_central_test_%)'};

            $this->info("Removing {$name}...");

            DB::statement("DROP DATABASE IF EXISTS `{$name}`");
        }
    }

    private function dropQuotesTestDatabases(): void
    {
        $databases = DB::select("SHOW DATABASES LIKE 'test_quotes_test_%'");

        foreach ($databases as $database) {
            $name = $database->{'Database (test_quotes_test_%)'};

            $this->info("Removing {$name}...");

            DB::statement("DROP DATABASE IF EXISTS `{$name}`");
        }
    }

    private function dropTenantTestDatabases(): void
    {
        $databases = DB::select("SHOW DATABASES LIKE 'test_tenant_%'");

        foreach ($databases as $database) {
            $name = $database->{'Database (test_tenant_%)'};

            $this->info("Removing {$name}...");

            DB::statement("DROP DATABASE IF EXISTS `{$name}`");
        }
    }

    private function recreateCentralTestDatabase()
    {
        $this->info('Creating test_central...');

        DB::statement('CREATE DATABASE IF NOT EXISTS `test_central`');
    }
}
