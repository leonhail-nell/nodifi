<?php

declare(strict_types=1);

namespace Tests\Concerns;

use Glhd\Bits\Config\SnowflakesConfig;
use Glhd\Bits\Contracts\MakesSnowflakes;
use Glhd\Bits\Factories\SnowflakeFactory;
use Glhd\Bits\SequenceResolvers\InMemorySequenceResolver;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\ParallelTesting;

trait MocksSnowflakes
{
    protected $snowflakeWorkerId = null;

    /**
     * This allows us to mock calls when generating snowflakes, with predictable outcomes.
     */
    public function mockSnowflakes(): void
    {
        $this->snowflakeWorkerId = match (true) {
            ! is_null($this->snowflakeWorkerId) => $this->snowflakeWorkerId,
            ParallelTesting::token() !== false => (int) ParallelTesting::token(),
            default => 1
        };

        $this->app->singleton(MakesSnowflakes::class, function ($app) {
            return new SnowflakeFactory(
                epoch: Date::parse($app->config->get('bits.epoch')), // No data should exist before Nodifi existed
                datacenter_id: 1,
                worker_id: $this->snowflakeWorkerId,
                config: $app->make(SnowflakesConfig::class),
                sequence: new InMemorySequenceResolver()
            );
        });
    }

    protected function setSnowflakeWorkerId(int $workerId): void
    {
        $this->snowflakeWorkerId = $workerId;

        $this->mockSnowflakes();
    }

    protected function setupMocksSnowflakes(): void
    {
        $this->mockSnowflakes();
    }

    protected function withSequence(int $sequence): self
    {
        return $this;
    }

    protected function withWorker(int $workerId): self
    {
        $this->snowflakeWorkerId = $workerId;

        return $this;
    }
}
