<?php

namespace Tests\Feature\Api\Contracts;

use App\Models\Application\Commitment;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MakesJsonApiRequests::class,
)->group('Contract');

beforeEach(function () {
    $this->actor = $this->resolveActor('admin');

    Passport::actingAs($this->actor);
});

it('returns the paginated list of commitments', function (): void {
    /** @var \App\Models\Application\Commitment $commitment */
    $commitment = Commitment::factory()->times(2)->create([
        'committer_user_id' => (string) $this->actor->id,
    ]);

    $this
        ->withResourceType('commitments')
        ->doSearch()
        ->assertOk()
        ->assertFetchedMany($commitment)
        ->assertJsonSchema('schemas/commitment.index.json');
});

it('checks the schema format of a single commitment', function (): void {
    /** @var \App\Models\Application\Commitment $commitment */
    $commitment = Commitment::factory()->create([
        'committer_user_id' => (string) $this->actor->id,
    ]);

    $this
        ->withResourceType('commitments')
        ->doRead($commitment->getKey())
        ->assertOk()
        ->assertFetchedOne($commitment)
        ->assertJsonSchema('schemas/commitment.show.json');
});
