<?php

namespace Tests\Concerns;

use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;

trait MocksGuzzle
{
    /**
     * @param  Response[]  $responses
     * @param  Middleware[]  $middleware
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
