<?php

namespace Tests\Unit\SimpleKyc;

use App\Nodifi\SimpleKyc\Contracts\Client;
use App\Nodifi\SimpleKyc\FakeSimpleKycClient;
use App\Nodifi\SimpleKyc\Resources\Application;
use BadMethodCallException;
use Illuminate\Support\Facades\App;
use Tests\TestCase;

/**
 * @group SimpleKyc
 */
class UpdateApplicationTest extends TestCase
{
    /**
     * @test
     *
     * @group SimpleKyc-Integration
     */
    public function it_updates_an_application(): void
    {
        App::singleton(Client::class, FakeSimpleKycClient::class);

        // This method isn't actually implemented
        $this->expectException(BadMethodCallException::class);

        App::make(Client::class)->updateApplication(
            Application::forId('1111-2222-3333-4444')
        );
    }
}
