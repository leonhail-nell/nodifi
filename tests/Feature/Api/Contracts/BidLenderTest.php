<?php

namespace Tests\Feature\Api\Contracts;

use App\Models\Application\BidLender;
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

it('returns the paginated list of bid lenders', function (): void {
    /** @var \App\Models\Application\BidLender $bidLender */
    $bidLender = BidLender::factory()->times(2)->create();

    $this
        ->withResourceType('bid-lenders')
        ->doSearch()
        ->assertOk()
        ->assertFetchedMany($bidLender)
        ->assertJsonSchema('schemas/bid-lender.index.json');
});

it('checks the schema format of a bid lender', function (): void {
    /** @var \App\Models\Application\BidLender $bidLender */
    $bidLender = BidLender::factory()->create();

    $this
        ->withResourceType('bid-lenders')
        ->doRead($bidLender->getKey())
        ->assertOk()
        ->assertFetchedOne($bidLender)
        ->assertJsonSchema('schemas/bid-lender.show.json');
});

it('sets valid payment terms enum values', function (?string $paymentTerms): void {
    /** @var \App\Models\Application\BidLender $bidLender */
    $bidLender = BidLender::factory()->create([
        'payment_terms' => $paymentTerms,
    ]);

    $this
        ->withResourceType('bid-lenders')
        ->doRead($bidLender->getKey())
        ->assertOk()
        ->assertFetchedOne($bidLender)
        ->assertJsonSchema('schemas/bid-lender.show.json');
})->with('paymentTermsDataProvider');

dataset('paymentTermsDataProvider', function () {
    yield 'In Arrears' => ['In Arrears'];

    yield 'In Advance' => ['In Advance'];

    yield 'Null' => [null];
});
