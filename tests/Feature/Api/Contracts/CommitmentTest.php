<?php

namespace Tests\Feature\Api\Contracts;

use App\Models\Application\Commitment;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

class CommitmentTest extends TenantedTestCase
{
    use MakesJsonApiRequests;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actor = $this->resolveActor('admin');

        Passport::actingAs($this->actor);
    }

    /** @test */
    public function it_returns_the_paginated_list_of_commitments(): void
    {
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
    }

    /** @test */
    public function it_checks_the_schema_format_of_a_single_commitment(): void
    {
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
    }
}
