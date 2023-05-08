<?php

namespace Tests\Unit\SimpleKyc;

use App\Nodifi\SimpleKyc\Contracts\Client;
use App\Nodifi\SimpleKyc\FakeSimpleKycClient;
use App\Nodifi\SimpleKyc\Resources\Application;
use App\Nodifi\SimpleKyc\Resources\Response\GetApplicationTreeService\Data;
use App\Nodifi\SimpleKyc\Resources\Response\GetApplicationTreeService\Detail;
use App\Nodifi\SimpleKyc\Resources\Response\GetApplicationTreeServiceResponse;
use Illuminate\Support\Facades\App;
use Tests\TestCase;

/**
 * @group SimpleKyc
 */
class GetApplicationTreeServiceTest extends TestCase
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
    public function it_can_transform_a_get_application_tree_service_response_with_no_data(): void
    {
        $response = $this
            ->client
            ->overrideResponse('simplekyc-api-response-getApplicationTreeService-nominee')
            ->getApplicationTreeService(Application::forId('8200-2396-7882-4078'), 'nominee');

        $this->assertInstanceOf(GetApplicationTreeServiceResponse::class, $response);

        $this->assertTrue($response->response);
        $this->assertSame('done', $response->status);
        $this->assertEmpty($response->data);
    }

    /**
     * @test
     *
     * @group SimpleKyc-Unit
     */
    public function it_can_transform_a_get_application_tree_service_response(): void
    {
        $response = $this->client->getApplicationTreeService(Application::forId('8200-2396-7882-4078'), 'ubos');

        $this->assertInstanceOf(GetApplicationTreeServiceResponse::class, $response);

        $this->assertTrue($response->response);
        $this->assertSame('done', $response->status);
        $this->assertContainsOnlyInstancesOf(Data::class, $response->data);

        tap($response->data[0], function (Data $data) {
            $this->assertSame(10218, $data->id);
            $this->assertSame('ubo', $data->type);
            $this->assertSame(2456, $data->application_id);
            $this->assertSame('CORRINA DAVISON', $data->display_name);
            $this->assertSame('AMERICAN EXPRESS AUSTRALIA LIMITED #10244 :> DAVISON CORRINA', $data->path);

            $this->assertInstanceOf(Detail::class, $data->detail);
        });
    }
}
