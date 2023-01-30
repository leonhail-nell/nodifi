<?php

namespace Tests\Feature\Api\Contracts;

use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class BidTest extends TenantedTestCase
{
    use MakesJsonApiRequests;

    protected function setUp(): void
    {
        parent::setUp();

        Passport::actingAs($this->resolveActor('admin'));
    }

    /** @test */
    public function it_returns_the_paginated_list_of_bids()
    {
        /** @var \App\Models\Application\Bid $bid */
        $bid = FactoryHelpers::factory('bids', 2)->create();

        $this
            ->withResourceType('bids')
            ->doSearch()
            ->assertOk()
            ->assertFetchedMany($bid)
            ->assertJsonSchema('schemas/bid.index.json');
    }

    /**
     * @test
     *
     * @dataProvider tmdClientRecommendationReasonProvider
     */
    public function it_sets_valid_tmd_client_recommendation_reason_enum_values(?string $tmdClientRecommendationReason)
    {
        /* @var \App\Models\Application\Bid $bid */
        $bid = FactoryHelpers::factory('bids')->state('with-application')->create([
            'tmd_client_recommendation_reason' => $tmdClientRecommendationReason,
        ]);

        $this
            ->withResourceType('bids')
            ->doRead($bid->getKey())
            ->assertOk()
            ->assertFetchedOne($bid)
            ->assertJsonSchema('schemas/bid.show.json');
    }

    /**
     * @test
     *
     * @dataProvider tmdClientFitProvider
     */
    public function it_sets_valid_tmd_client_fit_enum_values(?string $tmdClientFit)
    {
        /* @var \App\Models\Application\Bid $bid */
        $bid = FactoryHelpers::factory('bids')->state('with-application')->create([
            'tmd_client_fit' => $tmdClientFit,
        ]);

        $this
            ->withResourceType('bids')
            ->doRead($bid->getKey())
            ->assertOk()
            ->assertFetchedOne($bid)
            ->assertJsonSchema('schemas/bid.show.json');
    }

    public function tmdClientRecommendationReasonProvider(): iterable
    {
        yield 'Client Best Interest' => ['Client Best Interest'];
        yield 'Client Requested' => ['Client Requested'];
        yield 'Other' => ['Other'];
        yield 'Null' => [null];
    }

    public function tmdClientFitProvider(): iterable
    {
        yield 'Yes' => ['Yes'];
        yield 'No' => ['No'];
        yield 'Null' => [null];
    }
}
