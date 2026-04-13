<?php

declare(strict_types=1);

namespace App\Console\Commands;

use Fidry\CpuCoreCounter\CpuCoreCounter;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

#[Signature('test:reset-parallel')]
#[Description('Resets test databases when performing parallel testing')]
final class ResetParallel extends Command
{
    private $connections = [
        'nodifi',
        'quotes',
        'knowledge',
    ];

    public function handle(CpuCoreCounter $cpuCoreCounter): int
    {
        if (! app()->runningUnitTests()) {
            $this->error('Unable to run this command on any other environment but `testing`.');

            return Command::FAILURE;
        }

        $this->dropTokenisedDatabases();
        $this->createTokenisedDatabases($cpuCoreCounter);

        return Command::SUCCESS;
    }

    private function createTokenisedDatabases(CpuCoreCounter $cpuCoreCounter): void
    {
        $cores = $cpuCoreCounter->getAvailableForParallelisation()->availableCpus;

        foreach ($this->connections as $connection) {
            $this->info("Creating tokenised databases for {$connection}...");

            for ($i = 1; $i <= $cores; $i++) {
                DB::statement("CREATE DATABASE test_{$connection}_test_{$i}");
            }
        }
    }

    private function dropTokenisedDatabases(): void
    {
        foreach ($this->connections as $connection) {
            $this->info("Removing tokenised databases for {$connection}...");

            $databases = DB::select("SHOW DATABASES LIKE 'test_{$connection}_test_%'");

            foreach ($databases as $database) {
                $name = $database->{"Database (test_{$connection}_test_%)"};

                $this->info("  Removing {$name}...");

                DB::statement("DROP DATABASE IF EXISTS `{$name}`");
            }
        }
    }
}
