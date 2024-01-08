<?php

declare(strict_types=1);

namespace Tests\Concerns;

use Glhd\Bits\Config\SnowflakesConfig;
use Glhd\Bits\Contracts\MakesSnowflakes;
use Glhd\Bits\Factories\SnowflakeFactory;
use Glhd\Bits\SequenceResolvers\TestingSequenceResolver;
use Illuminate\Support\Facades\Date;

trait MocksSnowflakes
{
    protected $snowflakeWorkerId = 2;

    /**
     * This allows us to mock calls when generating snowflakes, with predictable outcomes.
     */
    public function mockSnowflakes(): void
    {
        $this->app->singleton(MakesSnowflakes::class, function ($app) {
            $sequence = 0;

            return new SnowflakeFactory(
                epoch: Date::parse($app['config']->get('bits.epoch')),
                datacenter_id: 1,
                worker_id: $this->snowflakeWorkerId,
                config: $app->make(SnowflakesConfig::class),
                sequence: new TestingSequenceResolver($sequence)
            );
        });
    }

    protected function setupMocksSnowflakes(): void
    {
        $this->mockSnowflakes();
    }

    protected function withWorker(int $workerId): self
    {
        $this->snowflakeWorkerId = $workerId;

        return $this;
    }
}
