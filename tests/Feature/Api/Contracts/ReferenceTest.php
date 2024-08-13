<?php

namespace Tests\Feature\Api\Contracts;

use App\Models\Application\Reference;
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

it('returns the paginated list of references', function (): void {
    /** @var \App\Models\Application\Reference $reference */
    $reference = Reference::factory()->times(2)->create();

    $this
        ->withResourceType('references')
        ->doSearch()
        ->assertOk()
        ->assertFetchedMany($reference)
        ->assertJsonSchema('schemas/reference.index.json');
});

it('sets valid relationship enum values', function (?string $relationship): void {
    /** @var \App\Models\Application\Reference $reference */
    $reference = Reference::factory()->create([
        'relationship' => $relationship,
    ]);

    $this
        ->withResourceType('references')
        ->doRead($reference->getKey())
        ->assertOk()
        ->assertFetchedOne($reference)
        ->assertJsonSchema('schemas/reference.show.json');
})->with('relationshipDataProvider');

it('sets valid is business enum values', function (?string $isBusiness): void {
    /** @var \App\Models\Application\Reference $reference */
    $reference = Reference::factory()->create([
        'is_business' => $isBusiness,
    ]);

    $this
        ->withResourceType('references')
        ->doRead($reference->getKey())
        ->assertOk()
        ->assertFetchedOne($reference)
        ->assertJsonSchema('schemas/reference.show.json');
})->with('isBusinessDataProvider');

dataset('relationshipDataProvider', function () {
    yield 'Friend' => ['Friend'];

    yield 'Family Member' => ['Family Member'];

    yield 'Accountant' => ['Accountant'];

    yield 'Landlord - RE Agent' => ['Landlord - RE Agent'];

    yield 'Landlord - Private' => ['Landlord - Private'];

    yield 'Trade' => ['Trade'];

    yield 'Work Colleague' => ['Work Colleague'];

    yield 'Null' => [null];
});

dataset('isBusinessDataProvider', function () {
    yield 'Yes' => ['Yes'];

    yield 'No' => ['No'];

    yield 'Null' => [null];
});
