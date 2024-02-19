<?php

declare(strict_types=1);

namespace Tests\Concerns;

use Omniphx\Forrest\Providers\Laravel\Facades\Forrest;
use Tests\Fakes\FakeForrestClient;

trait MocksForrest
{
    /**
     * @param (callable($mock): void) $callback
     */
    public function mockForrest(?callable $callback = null): void
    {
        Forrest::swap($this->mock(FakeForrestClient::class, $callback ?: fn () => true));
    }
}
