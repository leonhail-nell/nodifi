<?php

declare(strict_types=1);

namespace Tests;

use Database\Seeders\Quotes\QuotesSystemSeeder;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Artisan;

abstract class QuoteTestCase extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        Artisan::call('migrate:fresh', [
            '--database' => 'quotes',
            '--path' => 'database/migrations/quotes',
            '--seed' => true,
            '--seeder' => QuotesSystemSeeder::class,
        ]);
    }
}
