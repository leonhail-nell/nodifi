<?php

namespace Tests\Feature\Api\Contracts;

use App\Models\Application\Kind;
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

it('returns the paginated list of kinds', function (): void {
    $this
        ->withResourceType('kinds')
        ->doSearch()
        ->assertOk()
        ->assertJsonSchema('schemas/kind.index.json');
});

it('checks the schema format of a single kind', function (): void {
    /** @var \App\Models\Application\Kind $kind */
    $kind = Kind::factory()->create();

    $this
        ->withResourceType('kinds')
        ->doRead($kind->getKey())
        ->assertOk()
        ->assertFetchedOne($kind)
        ->assertJsonSchema('schemas/kind.show.json');
});
