<?php

declare(strict_types=1);

namespace App\Ai\Concerns;

use App\Ai\Middleware\TraceInDatabase;

trait DefaultMiddleware
{
    public function middleware(): array
    {
        return [
            new TraceInDatabase(),
        ];
    }
}
