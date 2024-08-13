<?php

namespace Tests\Feature\Api\Contracts;

use App\Models\Application\Bid;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MakesJsonApiRequests::class,
)->group('Contract');

beforeEach(function () {
    Passport::actingAs($this->resolveActor('admin'));
});

it('returns the paginated list of bids', function (): void {
    /** @var \App\Models\Application\Bid $bid */
    $bid = Bid::factory()->times(2)->create();

    $this
        ->withResourceType('bids')
        ->doSearch()
        ->assertOk()
        ->assertFetchedMany($bid)
        ->assertJsonSchema('schemas/bid.index.json');
});

it('sets valid tmd client recommendation reason enum values', function (?string $tmdClientRecommendationReason): void {
    /** @var \App\Models\Application\Bid $bid */
    $bid = Bid::factory()->withApplication()->create([
        'tmd_client_recommendation_reason' => $tmdClientRecommendationReason,
    ]);

    $this
        ->withResourceType('bids')
        ->doRead($bid->getKey())
        ->assertOk()
        ->assertFetchedOne($bid)
        ->assertJsonSchema('schemas/bid.show.json');
})->with('tmdClientRecommendationReasonProvider');

it('sets valid tmd client fit enum values', function (?string $tmdClientFit): void {
    /** @var \App\Models\Application\Bid $bid */
    $bid = Bid::factory()->withApplication()->create([
        'tmd_client_fit' => $tmdClientFit,
    ]);

    $this
        ->withResourceType('bids')
        ->doRead($bid->getKey())
        ->assertOk()
        ->assertFetchedOne($bid)
        ->assertJsonSchema('schemas/bid.show.json');
})->with('tmdClientFitProvider');

dataset('tmdClientRecommendationReasonProvider', function () {
    yield 'Client Best Interest' => ['Client Best Interest'];

    yield 'Client Requested' => ['Client Requested'];

    yield 'Other' => ['Other'];

    yield 'Null' => [null];
});

dataset('tmdClientFitProvider', function () {
    yield 'Yes' => ['Yes'];

    yield 'No' => ['No'];

    yield 'Null' => [null];
});
