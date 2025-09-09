<?php

declare(strict_types=1);

namespace Tests\Concerns;

use Database\Seeders\Knowledge\HemsTableSeeder;
use Database\Seeders\Tests\TestingSeeder;

trait HasNodifiKnowledge
{
    use RefreshDatabaseConnection;

    public function setUpHasNodifiKnowledge(): void
    {
        $this->refreshDatabaseConnection('mysql', [
            '--seeder' => TestingSeeder::class,
        ]);

        $this->refreshDatabaseConnection('knowledge', [
            '--path' => 'database/migrations/knowledge',
            '--seeder' => HemsTableSeeder::class,
        ]);
    }
}
