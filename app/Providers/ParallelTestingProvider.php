<?php

namespace App\Providers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\ParallelTesting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use PHPUnit\Framework\TestCase;

class ParallelTestingProvider extends ServiceProvider
{
    /** @var string[] */
    protected array $cnx = [
        'mysql',
        'quotes',
        'knowledge',
    ];

    public function boot(): void
    {
        ParallelTesting::setUpProcess(function (int $token) {
            // Scaffold the tokenised database connections we need
            foreach ($this->cnx as $connection) {
                $database = config("database.connections.{$connection}.database")."_test_{$token}";

                DB::purge($connection);
                Schema::dropDatabaseIfExists($database);
                Schema::createDatabase($database);

                config()->set("database.connections.{$connection}.database", $database);

                DB::reconnect($connection);
            }
        });

        ParallelTesting::setUpTestCase(function (int $token, TestCase $testCase) {
            // Make sure we're pointing to the tokenised databases
            foreach ($this->cnx as $connection) {
                $database = config("database.connections.{$connection}.database")."_test_{$token}";

                DB::purge($connection);
                config()->set("database.connections.{$connection}.database", $database);
                DB::reconnect($connection);
            }
        });
    }
}
