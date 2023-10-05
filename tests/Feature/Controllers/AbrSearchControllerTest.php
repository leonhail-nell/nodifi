<?php

namespace Tests\Feature\Controllers;

use App\Nodifi\Abr\Requests\SearchByAbn;
use App\Nodifi\Abr\Requests\SearchByAcn;
use App\Nodifi\Abr\Requests\SearchByName;
use Illuminate\Http\Response;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Saloon;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\TenantedTestCase;

/**
 * @group Abr
 */
class AbrSearchControllerTest extends TenantedTestCase
{
    use MatchesSnapshots;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actor = $this->resolveActor('admin');
    }

    /** @test */
    public function it_searches_for_business_entities()
    {
        Saloon::fake([
            SearchByName::class => MockResponse::fixture('abr/name-search-nodifi'),
        ]);

        $response = $this
            ->getJson(route('abr.search', [
                'type' => 'name',
                'searchTerm' => 'Nodifi',
            ]), $this->authenticateAsActor())
            ->assertOk();

        $this->assertMatchesJsonSnapshot($response->json());

    }

    /** @test */
    public function it_searches_for_business_abn_entity()
    {
        Saloon::fake([
            SearchByAbn::class => MockResponse::fixture('abr/abn-search-19619419028'),
        ]);

        $response = $this
            ->getJson(route('abr.search', [
                'type' => 'abn',
                'searchTerm' => '19619419028',
            ]), $this->authenticateAsActor())
            ->assertOk();

        $this->assertMatchesJsonSnapshot($response->json());
    }

    /** @test */
    public function it_searches_for_business_acn_entity()
    {
        Saloon::fake([
            SearchByAcn::class => MockResponse::fixture('abr/acn-search-619419028'),
        ]);

        $response = $this
            ->getJson(route('abr.search', [
                'type' => 'acn',
                'searchTerm' => '619419028',
            ]), $this->authenticateAsActor())
            ->assertOk();

        $this->assertMatchesJsonSnapshot($response->json());

    }

    /** @test */
    public function it_handles_a_500_error()
    {
        Saloon::fake([
            SearchByName::class => MockResponse::fixture('abr/abr-api-response-error'),
        ]);

        $this
            ->getJson(route('abr.search', [
                'searchTerm' => 'Nodifi',
            ]), $this->authenticateAsActor())
            ->assertStatus(Response::HTTP_BAD_REQUEST);
    }
}
