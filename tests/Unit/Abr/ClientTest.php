<?php

declare(strict_types=1);

namespace Tests\Unit\Abr;

use App\Nodifi\Abr\Exceptions\AbrClientException;
use App\Nodifi\Abr\Requests\SearchByAbn;
use App\Nodifi\Abr\Requests\SearchByAcn;
use App\Nodifi\Abr\Requests\SearchByName;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Saloon;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Concerns\HasPayloads;

/**
 * @group Abr
 * @group Abr-Integration
 */
class ClientTest extends AbrTestCase
{
    use HasPayloads;
    use MatchesSnapshots;

    /** @test */
    public function it_can_hit_the_search_by_name_endpoint(): void
    {
        Saloon::fake([
            SearchByName::class => MockResponse::fixture('abr/name-search-nodifi'),
        ]);

        $response = $this->client->searchByName(
            searchTerm: 'nodifi',
            activeAbn: false,
            state: null,
            postcode: ''
        );

        $this->assertMatchesSnapshot($response);
    }

    /** @test */
    public function it_can_hit_the_search_by_abn_endpoint(): void
    {
        Saloon::fake([
            SearchByAbn::class => MockResponse::fixture('abr/abn-search-19619419028'),
        ]);

        $response = $this->client->searchByAbn('19619419028');

        $this->assertMatchesSnapshot($response);
    }

    /** @test */
    public function it_can_hit_the_search_by_acn_endpoint(): void
    {
        Saloon::fake([
            SearchByAcn::class => MockResponse::fixture('abr/acn-search-619419028'),
        ]);

        $response = $this->client->searchByAcn('619419028');

        $this->assertMatchesSnapshot($response);
    }

    /** @test */
    public function it_handles_server_errors(): void
    {
        $this->expectException(AbrClientException::class);

        Saloon::fake([
            SearchByAbn::class => MockResponse::fixture('abr/abr-api-response-error'),
        ]);

        $this->client->searchByAbn('nodifi');
    }
}
