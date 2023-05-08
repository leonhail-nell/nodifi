<?php

namespace Tests\Feature\SimpleKyc;

use App\Nodifi\SimpleKyc\Contracts\Client;
use App\Nodifi\SimpleKyc\Exceptions\SimpleKycClientException;
use App\Nodifi\SimpleKyc\Resources\Application;
use App\Nodifi\SimpleKyc\Resources\Response\GetApplicationTreeService\Data;
use App\Nodifi\SimpleKyc\Resources\Response\GetApplicationTreeService\Detail;
use App\Nodifi\SimpleKyc\Resources\Response\GetApplicationTreeServiceResponse;
use Illuminate\Support\Facades\App;
use Spatie\Snapshots\MatchesSnapshots;

/**
 * @group SimpleKyc
 */
class ApplicationTreeServicesTest extends SimpleKyc
{
    use MatchesSnapshots;

    protected Client $client;

    protected function setUp(): void
    {
        parent::setUp();

        $this->client = App::make(Client::class);
    }

    /**
     * @test
     *
     * @group SimpleKyc-Integration
     */
    public function it_can_fetch_the_tree_services_for_an_application(): void
    {
        $response = $this->client->getApplicationTreeServices(
            Application::forId('3929-1272-4948-3539')
        );

        $this->assertTrue($this->client->isOk());
        $this->assertEquals('done', $response->status);
        $this->assertNotEmpty($response->services);

        $this->assertMatchesObjectSnapshot($response);
    }

    /**
     * @test
     *
     * @group SimpleKyc-Integration
     */
    public function it_handles_a_missing_application(): void
    {
        $this->expectException(SimpleKycClientException::class);
        $this->expectExceptionCode(400);

        $this->client->getApplicationTreeServices(
            new Application([
                'id' => 'this-app-is-invalid',
            ])
        );
    }

    /**
     * @test
     *
     * @group SimpleKyc-Integration
     */
    public function it_can_fetch_a_specific_tree_service_for_an_application(): void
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

    /**
     * @test
     *
     * @group SimpleKyc-Integration
     */
    public function it_can_fetch_a_specific_tree_service_for_an_application_with_no_data(): void
    {
        $response = $this->client->getApplicationTreeService(Application::forId('8200-2396-7882-4078'), 'nominee');

        $this->assertInstanceOf(GetApplicationTreeServiceResponse::class, $response);

        $this->assertTrue($response->response);
        $this->assertSame('done', $response->status);
        $this->assertEmpty($response->data);
    }
}
