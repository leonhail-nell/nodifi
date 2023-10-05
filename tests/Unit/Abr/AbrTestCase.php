<?php

declare(strict_types=1);

namespace Tests\Unit\Abr;

use App\Nodifi\Abr\AbrClient;
use Tests\TestCase;

abstract class AbrTestCase extends TestCase
{
    protected AbrClient $client;

    protected function setUp(): void
    {
        parent::setUp();

        $this->client = $this->app->make(AbrClient::class);
    }
}
