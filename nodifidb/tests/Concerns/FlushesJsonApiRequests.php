<?php

namespace Tests\Concerns;

use CloudCreativity\LaravelJsonApi\Routing\Route;

trait FlushesJsonApiRequests
{
    /**
     * As the JSON API package we use is not designed to be able to make multiple
     * HTTP requests within a single test case we need to be able to flush the
     * package's request state between each call to our JSON API endpoints.
     */
    protected function flushRequest(): void
    {
        $this->app->forgetInstance(Route::class);
    }
}
