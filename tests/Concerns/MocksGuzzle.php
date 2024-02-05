<?php

namespace Tests\Concerns;

use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;

trait MocksGuzzle
{
    /**
     * @param  \GuzzleHttp\Psr7\Response[]  $responses
     * @param  \GuzzleHttp\Middleware[]  $middleware
     */
    public function mockGuzzle(array $responses = [], array $middleware = []): void
    {
        $mock = new MockHandler($responses);

        $stack = HandlerStack::create($mock);

        foreach ($middleware as $m) {
            $stack->push($m);
        }

        $client = new Client(['handler' => $stack]);

        $this->app->instance(Client::class, $client);
    }
}
