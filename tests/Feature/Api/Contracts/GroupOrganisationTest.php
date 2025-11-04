<?php

namespace Tests\Feature\Api\Contracts;

use App\Models\Application\GroupOrganisation;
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

it('returns the paginated list of organisations', function (): void {
    $this
        ->withResourceType('organisations')
        ->doSearch()
        ->assertOk()
        ->assertJsonSchema('schemas/organisation.index.json');
});

it('checks the schema format of a single organisation', function (): void {
    /** @var \App\Models\Application\GroupOrganisation $organisation */
    $organisation = GroupOrganisation::factory()->create([
        'slug' => 'my-organisation',
    ]);

    $this
        ->withResourceType('organisations')
        ->doRead($organisation->getKey())
        ->assertOk()
        ->assertFetchedOne($organisation)
        ->assertJsonSchema('schemas/organisation.show.json');
});
