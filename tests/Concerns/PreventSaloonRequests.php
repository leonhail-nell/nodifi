<?php

declare(strict_types=1);

namespace Tests\Concerns;

use Saloon\Config;
use Saloon\MockConfig;

trait PreventSaloonRequests
{
    public function setupPreventSaloonRequests(): void
    {
        Config::preventStrayRequests();

        MockConfig::throwOnMissingFixtures();
    }
}
