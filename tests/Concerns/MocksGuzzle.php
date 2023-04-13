<?php

namespace Tests\Concerns;

use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;

trait MocksGuzzle
{
    /**
     * @param  \GuzzleHttp\Psr7\Response[]  $responses
     */
    public function mockGuzzle(array $responses = []): void
    {
        $mock = new MockHandler($responses);

        $handler = HandlerStack::create($mock);
        $client = new Client(['handler' => $handler]);

        $this->app->instance(Client::class, $client);
    }
}
