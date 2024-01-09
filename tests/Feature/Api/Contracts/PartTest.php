<?php

namespace Tests\Feature\Api\Contracts;

use App\Models\Application\Part;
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

it('returns the paginated list of parts', function (): void {
    /** @var \App\Models\Application\Part $part */
    $part = Part::factory()->times(2)->create();

    $this
        ->withResourceType('parts')
        ->doSearch()
        ->assertOk()
        ->assertFetchedMany($part)
        ->assertJsonSchema('schemas/part.index.json');
});

it('checks the schema format of a single part', function (): void {
    /** @var \App\Models\Application\Part $part */
    $part = Part::factory()->create();

    $this
        ->withResourceType('parts')
        ->doRead($part->getKey())
        ->assertOk()
        ->assertFetchedOne($part)
        ->assertJsonSchema('schemas/part.show.json');
});
