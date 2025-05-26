<?php

declare(strict_types=1);

namespace Tests;

use Database\Seeders\Quotes\QuotesSystemSeeder;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Foundation\Testing\RefreshDatabaseState;
use Illuminate\Support\Facades\Artisan;

abstract class QuoteTestCase extends TestCase
{
    use DatabaseTransactions;

    protected $connectionsToTransact = ['quotes'];

    protected function setUp(): void
    {
        parent::setUp();

        if ($this->isParallelTesting()) {
            return;
        }

        if (! RefreshDatabaseState::$migrated) {
            Artisan::call('migrate:fresh', [
                '--database' => 'quotes',
                '--path' => 'database/migrations/quotes',
                '--seed' => true,
                '--seeder' => QuotesSystemSeeder::class,
            ]);

            $this->app[Kernel::class]->setArtisan(null);

            RefreshDatabaseState::$migrated = true;
        }
    }
}
