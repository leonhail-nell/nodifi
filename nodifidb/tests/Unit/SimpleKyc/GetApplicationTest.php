<?php

namespace Tests\Unit\SimpleKyc;

use App\Nodifi\SimpleKyc\Contracts\Client;
use App\Nodifi\SimpleKyc\Resources\Application;
use Illuminate\Support\Facades\App;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\TestCase;

class GetApplicationTest extends TestCase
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
    public function it_can_fetch_an_existing_application()
    {
        $response = $this->client->getFullTree(
            new Application([
                'id' => '3929-1272-4948-3539',
            ])
        );

        $this->assertTrue($this->client->isOk());
        $this->assertEquals('done', data_get($response, 'status'));
    }

    /**
     * @test
     * @group SimpleKyc
     */
    public function it_handles_a_missing_application()
    {
        $response = $this->client->getFullTree(
            new Application([
                'id' => 'this-app-is-invalid',
            ])
        );

        $this->assertFalse($this->client->isOk());
        $this->assertTrue($this->client->hasClientError());
        $this->assertMatchesJsonSnapshot($response);
    }
}
