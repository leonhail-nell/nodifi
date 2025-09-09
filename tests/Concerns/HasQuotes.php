<?php

declare(strict_types=1);

namespace Tests\Concerns;

use Database\Seeders\Quotes\QuotesSystemSeeder;

trait HasQuotes
{
    use RefreshDatabaseConnection;

    public function setUpHasQuotes(): void
    {
        $this->refreshDatabaseConnection('quotes', [
            '--path' => 'database/migrations/quotes',
            '--seeder' => QuotesSystemSeeder::class,
        ]);
    }
}
