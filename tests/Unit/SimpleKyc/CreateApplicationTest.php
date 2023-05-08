<?php

namespace Tests\Unit\SimpleKyc;

use App\Nodifi\SimpleKyc\Contracts\Client;
use App\Nodifi\SimpleKyc\FakeSimpleKycClient;
use App\Nodifi\SimpleKyc\Resources\Application;
use Illuminate\Support\Facades\App;
use Tests\TestCase;

/**
 * @group SimpleKyc
 */
class CreateApplicationTest extends TestCase
{
    protected FakeSimpleKycClient $client;

    protected function setUp(): void
    {
        parent::setUp();

        $this->app->singleton(Client::class, FakeSimpleKycClient::class);

        $this->client = App::make(Client::class);
    }

    /**
     * @test
     *
     * @group SimpleKyc-Unit
     */
    public function it_transforms_create_application_responses(): void
    {
        $application = $this->client->createApplication(Application::forBusiness('92108952085'));

        $this->assertInstanceOf(Application::class, $application);
        $this->assertSame('8200-2396-7882-4078', $application->applicationId);
    }
}
