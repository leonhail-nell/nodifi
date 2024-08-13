<?php

namespace Tests\Feature\Api\Contracts;

use App\Models\Application\Business;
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

it('returns the paginated list of businesses', function (): void {
    /** @var \App\Models\Application\Business $business */
    $business = Business::factory()->times(2)->create();

    $this
        ->withResourceType('businesses')
        ->doSearch()
        ->assertOk()
        ->assertFetchedMany($business)
        ->assertJsonSchema('schemas/business.index.json');
});

it('checks the schema format of a single business', function (): void {
    /** @var \App\Models\Application\Business $business */
    $business = Business::factory()->create();

    $this
        ->withResourceType('businesses')
        ->doRead($business->getKey())
        ->assertOk()
        ->assertFetchedOne($business)
        ->assertJsonSchema('schemas/business.show.json');
});

it('sets valid for gst registered enum values', function (?string $boolean): void {
    /** @var \App\Models\Application\Business $business */
    $business = Business::factory()->create([
        'gst_registered' => $boolean,
    ]);

    $this
        ->withResourceType('businesses')
        ->doRead($business->getKey())
        ->assertOk()
        ->assertFetchedOne($business)
        ->assertJsonSchema('schemas/business.show.json');
})->with('booleanDataProvider');

it('sets valid for deposit available enum values', function (?string $boolean): void {
    /** @var \App\Models\Application\Business $business */
    $business = Business::factory()->create([
        'deposit_available' => $boolean,
    ]);

    $this
        ->withResourceType('businesses')
        ->doRead($business->getKey())
        ->assertOk()
        ->assertFetchedOne($business)
        ->assertJsonSchema('schemas/business.show.json');
})->with('booleanDataProvider');

it('sets valid for last tax return available enum values', function (?string $boolean): void {
    /** @var \App\Models\Application\Business $business */
    $business = Business::factory()->create([
        'last_tax_return_available' => $boolean,
    ]);

    $this
        ->withResourceType('businesses')
        ->doRead($business->getKey())
        ->assertOk()
        ->assertFetchedOne($business)
        ->assertJsonSchema('schemas/business.show.json');
})->with('booleanDataProvider');

it('sets valid for cash flow forecast available enum values', function (?string $boolean): void {
    /** @var \App\Models\Application\Business $business */
    $business = Business::factory()->create([
        'cash_flow_forecast_available' => $boolean,
    ]);

    $this
        ->withResourceType('businesses')
        ->doRead($business->getKey())
        ->assertOk()
        ->assertFetchedOne($business)
        ->assertJsonSchema('schemas/business.show.json');
})->with('booleanDataProvider');

dataset('booleanDataProvider', function () {
    yield 'Yes' => ['Yes'];

    yield 'No' => ['No'];

    yield 'Null' => [null];
});
