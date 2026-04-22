<?php

declare(strict_types=1);

namespace App\Ai\Concerns;

use App\Ai\Middleware\MockAgentCalls;
use App\Ai\Middleware\TraceInDatabase;
use App\Ai\Middleware\TraceInDatadog;

trait DefaultMiddleware
{
    public function middleware(): array
    {
        return [
            new MockAgentCalls(),
            new TraceInDatabase(),
            new TraceInDatadog(),
        ];
    }
}
