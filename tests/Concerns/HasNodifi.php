<?php

declare(strict_types=1);

namespace Tests\Concerns;

use Database\Seeders\Tests\TestingSeeder;

trait HasNodifi
{
    use RefreshDatabaseConnection;

    public function setupHasNodifi(): void
    {
        $this->refreshDatabaseConnection('mysql', [
            '--seeder' => TestingSeeder::class,
        ]);
    }
}
