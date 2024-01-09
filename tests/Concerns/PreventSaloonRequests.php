<?php

declare(strict_types=1);

namespace Tests\Concerns;

use Saloon\Helpers\Config;

trait PreventSaloonRequests
{
    public function setupPreventSaloonRequests(): void
    {
        Config::preventStrayRequests();
    }
}
