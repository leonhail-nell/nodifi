<?php

namespace Tests\Unit\GlassGuide;

use App\Nodifi\GlassGuide\Contracts\Client;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\TestCase;

class GlassGuideClientTest extends TestCase
{
    use MatchesSnapshots;

    private Client $client;

    public function setUp(): void
    {
        parent::setUp();

        $this->client = $this->app->get(Client::class);
    }

    /** @test */
    public function it_can_get_years()
    {
        $response = $this->client->getYears();

        $this->assertMatchesSnapshot($response);
    }

    /** @test */
    public function it_can_get_manufacturers()
    {
        $response = $this->client->getManufacturers('2022');

        $this->assertMatchesSnapshot($response);
    }

    /** @test */
    public function it_can_get_models()
    {
        $response = $this->client->getModels('2022', 'TOY');

        $this->assertMatchesSnapshot($response);
    }

    /** @test */
    public function it_can_get_variants()
    {
        $response = $this->client->getVariants('2022', 'TOY', 'CAM');

        $this->assertMatchesSnapshot($response);
    }

    /** @test */
    public function it_can_get_auto_details()
    {
        $response = $this->client->getAutoDetails('2022', 'TOY', 'CAM', 'ASCENT + SAT NAV HYBRID');

        $this->assertMatchesSnapshot($response);
    }

    /** @test */
    public function it_can_get_auto_details_specification()
    {
        $response = $this->client->getAutoDetailsSpecification('08XK22');

        $this->assertMatchesSnapshot($response);
    }

    /** @test */
    public function it_can_get_kilometers_adjustment()
    {
        $response = $this->client->getKilometersAdjustment('08XI22', 12, 15);

        $this->assertMatchesSnapshot($response);
    }
}
