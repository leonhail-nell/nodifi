<?php

declare(strict_types=1);

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Console\Command\Command as SymfonyCommand;

final class ResetParallel extends Command
{
    protected $signature = 'test:reset-parallel';

    protected $description = 'Resets test databases when performing parallel testing';

    public function handle()
    {
        if (! app()->environment('testing')) {
            $this->error('Unable to run this command on any other environment but `testing`.');

            return SymfonyCommand::FAILURE;
        }

        $testDatabases = DB::select("SHOW DATABASES LIKE 'test_%'");

        foreach ($testDatabases as $database) {
            $name = $database->{'Database (test_%)'};

            $this->info("Removing {$name}...");

            DB::statement("DROP DATABASE IF EXISTS `{$name}`");
        }

        $this->info('Creating test_central...');

        DB::statement('CREATE DATABASE IF NOT EXISTS `test_central`');

        return SymfonyCommand::SUCCESS;
    }
}
