<?php

namespace Tests\Unit\SimpleKyc;

use App\Nodifi\SimpleKyc\Contracts\Client;
use App\Nodifi\SimpleKyc\FakeSimpleKycClient;
use App\Nodifi\SimpleKyc\Resources\Application;
use App\Nodifi\SimpleKyc\Resources\Response\GetApplicationTreeServicesResponse;
use Illuminate\Support\Facades\App;
use Tests\TestCase;

/**
 * @group SimpleKyc
 */
class GetApplicationTreeServicesTest extends TestCase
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
    public function it_transforms_a_get_application_tree_services_response(): void
    {
        $response = $this->client->getApplicationTreeServices(
            Application::forId('3285-4024-4257-4958')
        );

        $this->assertInstanceOf(GetApplicationTreeServicesResponse::class, $response);

        $this->assertTrue($response->response);
        $this->assertSame('done', $response->status);
        $this->assertIsArray($response->services);

        $this->assertSame('country', $response->services[0]);
    }
}
