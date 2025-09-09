<?php

declare(strict_types=1);

namespace Tests\Concerns;

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Testing\DatabaseTransactionsManager;
use Tests\RefreshDatabaseState;

trait RefreshDatabaseConnection
{
    public function beginDatabaseTransaction(string $name)
    {
        $database = $this->app->make('db');

        $this->app->instance('db.transactions', $transactionsManager = new DatabaseTransactionsManager([$name]));

        $connection = $database->connection($name);

        $connection->setTransactionManager($transactionsManager);

        $dispatcher = $connection->getEventDispatcher();

        $connection->unsetEventDispatcher();
        $connection->beginTransaction();
        $connection->setEventDispatcher($dispatcher);

        $this->beforeApplicationDestroyed(function () use ($database, $name) {
            $connection = $database->connection($name);
            $dispatcher = $connection->getEventDispatcher();

            $connection->unsetEventDispatcher();

            if ($connection->getPdo() && ! $connection->getPdo()->inTransaction()) {
                RefreshDatabaseState::$migrated[$name] = false;
            }

            $connection->rollBack();
            $connection->setEventDispatcher($dispatcher);
            $connection->disconnect();
        });
    }

    protected function refreshDatabaseConnection(string $name, array $migrateFreshUsing = []): void
    {
        if (! (RefreshDatabaseState::$migrated[$name] ?? false)) {
            $this->artisan('migrate:fresh', array_filter($migrateFreshUsing + [
                '--database' => $name,
            ]));

            $this->app[Kernel::class]->setArtisan(null);

            RefreshDatabaseState::$migrated[$name] = true;
        }

        $this->beginDatabaseTransaction($name);

        foreach ($this->seeders ?? [] as $seeder) {
            $this->artisan('db:seed', [
                '--class' => $seeder,
            ]);
        }
    }
}
