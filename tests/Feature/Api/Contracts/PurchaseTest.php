<?php

namespace Tests\Feature\Api\Contracts;

use App\Models\Application\Purchase;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Illuminate\Support\Str;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MakesJsonApiRequests::class,
)->group('Contract');

beforeEach(function () {
    Passport::actingAs($this->resolveActor('admin'));
});

it('can list purchase resource', function (): void {
    $purchase = Purchase::factory()->withApplication()->create();
    $purchase->kind()->associate('13-18')->save();

    $this
        ->withResourceType('purchases')
        ->doSearch()
        ->assertOk()
        ->assertJsonSchema('schemas/purchase.index.json');
});

it('can show purchase resource', function (): void {
    $purchase = Purchase::factory()->withApplication()->create();
    $purchase->kind()->associate('13-18')->save();

    $this
        ->withResourceType('purchases')
        ->doRead($purchase->getKey())
        ->assertOk()
        ->assertFetchedOne($purchase)
        ->assertJsonSchema('schemas/purchase.show.json');
});

it('sets valid purchase known enum values', function (?string $purchaseKnown): void {
    /** @var \App\Models\Application\Purchase */
    $purchase = Purchase::factory()->withApplication()->create([
        'purchase_known' => $purchaseKnown,
    ]);

    $this
        ->withResourceType('purchases')
        ->doRead($purchase->getKey())
        ->assertOk()
        ->assertFetchedOne($purchase)
        ->assertJsonSchema('schemas/purchase.show.json');
})->with('purchaseKnownDataProvider');

it('sets valid condition enum values', function (?string $condition): void {
    /** @var \App\Models\Application\Purchase */
    $purchase = Purchase::factory()->withApplication()->create([
        'condition' => $condition,
    ]);

    $this
        ->withResourceType('purchases')
        ->doRead($purchase->getKey())
        ->assertOk()
        ->assertFetchedOne($purchase)
        ->assertJsonSchema('schemas/purchase.show.json');
})->with('conditionDataProvider');

it('accepts hundred characters of colour value', function (): void {
    /** @var \App\Models\Application\Purchase */
    $purchase = Purchase::factory()->withApplication()->create([
        'colour' => Str::random(100),
    ]);

    $this
        ->withResourceType('purchases')
        ->doRead($purchase->getKey())
        ->assertOk();
});

it('sets valid registration state enum values', function (?string $registrationState): void {
    /** @var \App\Models\Application\Purchase */
    $purchase = Purchase::factory()->withApplication()->create([
        'registration_state' => $registrationState,
    ]);

    $this
        ->withResourceType('purchases')
        ->doRead($purchase->getKey())
        ->assertOk()
        ->assertFetchedOne($purchase)
        ->assertJsonSchema('schemas/purchase.show.json');
})->with('registrationStateDataProvider');

dataset('purchaseKnownDataProvider', function () {
    yield 'Yes' => ['Yes'];

    yield 'No' => ['No'];

    yield 'Null' => [null];
});

dataset('conditionDataProvider', function () {
    yield 'New' => ['New'];

    yield 'Demo' => ['Demo'];

    yield 'Used' => ['Used'];

    yield 'Null' => [null];
});

dataset('registrationStateDataProvider', function () {
    yield 'Australian Capital Territory' => ['Australian Capital Territory'];

    yield 'New South Wales' => ['New South Wales'];

    yield 'Northern Territory' => ['Northern Territory'];

    yield 'Queensland' => ['Queensland'];

    yield 'South Australia' => ['South Australia'];

    yield 'Tasmania' => ['Tasmania'];

    yield 'Victoria' => ['Victoria'];

    yield 'Western Australia' => ['Western Australia'];

    yield 'Outside Australia' => ['Outside Australia'];

    yield 'Null' => [null];
});
