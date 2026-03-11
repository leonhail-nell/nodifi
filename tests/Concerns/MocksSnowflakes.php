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
     * Process-static sequence resolver so the sequence number persists
     * across app instance rebuilds (i.e. between tests within the same
     * parallel process). This prevents snowflake ID collisions caused by
     * glhd/bits v0.6+ using a deterministic worker_id (ParallelTesting::token)
     * combined with a fresh sequence resolver per test.
     */
    private static ?InMemorySequenceResolver $snowflakeSequenceResolver = null;

    /**
     * This allows us to mock calls when generating snowflakes, with predictable outcomes.
     */
    public function mockSnowflakes(): void
    {
        // Reuse the same resolver for the lifetime of the process so that the
        // sequence increments across test boundaries rather than resetting to 0.
        static::$snowflakeSequenceResolver ??= new InMemorySequenceResolver();

        $this->snowflakeWorkerId = match (true) {
            ! is_null($this->snowflakeWorkerId) => $this->snowflakeWorkerId,
            ParallelTesting::token() !== false => (int) ParallelTesting::token(),
            default => 1
        };

        $this->app->singleton(MakesSnowflakes::class, function ($app) {
            $factory = new SnowflakeFactory(
                epoch: Date::parse($app->config->get('bits.epoch')), // No data should exist before Nodifi existed
                datacenter_id: 1,
                worker_id: $this->snowflakeWorkerId,
                config: $app->make(SnowflakesConfig::class),
                sequence: static::$snowflakeSequenceResolver,
            );

            // glhd/bits v0.5+ no longer follows Carbon::setTestNow, so we must wire up
            // the factory's own test now resolver to use Laravel's Date facade.
            $factory->setTestNow(fn () => Date::now());

            return $factory;
        });
    }

    protected function setSnowflakeWorkerId(int $workerId): void
    {
        $this->snowflakeWorkerId = $workerId;

        $this->mockSnowflakes();
    }

    /**
     * Reset the process-static sequence resolver so the next snowflake generated
     * by this test starts at sequence 0. Use this when a test asserts a specific
     * hardcoded snowflake ID that depends on being the first generated at a given
     * timestamp.
     */
    protected function resetSnowflakeSequence(): void
    {
        static::$snowflakeSequenceResolver = null;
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
