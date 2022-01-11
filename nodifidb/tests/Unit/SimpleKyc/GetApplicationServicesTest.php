<?php

namespace Tests\Unit\SimpleKyc;

use App\Nodifi\SimpleKyc\Contracts\Client;
use App\Nodifi\SimpleKyc\Resources\Application;
use Illuminate\Support\Facades\App;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\TestCase;

class GetApplicationServicesTest extends TestCase
{
    use MatchesSnapshots;

    protected Client $client;

    public function setUp(): void
    {
        parent::setUp();

        $this->client = App::make(Client::class);
    }

    /**
     * @test
     * @group SimpleKyc
     */
    public function it_can_fetch_the_tree_services_for_an_application()
    {
        $response = $this->client->getTreeServices(
            new Application([
                'id' => '3929-1272-4948-3539',
            ])
        );

        $this->assertTrue($this->client->isOk());
        $this->assertEquals('done', data_get($response, 'status'));
        $this->assertMatchesJsonSnapshot($response);
    }

    /**
     * @test
     * @group SimpleKyc
     */
    public function it_handles_a_missing_application()
    {
        $response = $this->client->getTreeServices(
            new Application([
                'id' => 'this-app-is-invalid',
            ])
        );

        $this->assertFalse($this->client->isOk());
        $this->assertTrue($this->client->hasClientError());
        $this->assertMatchesJsonSnapshot($response);
    }
}
