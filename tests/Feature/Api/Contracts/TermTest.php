<?php

namespace Tests\Feature\Api\Contracts;

use App\Models\Application\Term;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Database\Seeders\Terms\TermSeeder;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

class TermTest extends TenantedTestCase
{
    use MakesJsonApiRequests;

    protected function setUp(): void
    {
        parent::setUp();

        Passport::actingAs($this->resolveActor('admin'));
    }

    /** @test */
    public function it_returns_the_paginated_list_of_terms(): void
    {
        $this->seed(TermSeeder::class);

        $this
            ->withResourceType('terms')
            ->doSearch()
            ->assertOk()
            ->assertJsonSchema('schemas/term.index.json');
    }

    /** @test */
    public function it_checks_the_schema_format_of_a_single_term(): void
    {
        /** @var \App\Models\Application\Term $term */
        $term = Term::factory()->create();

        $this
            ->withResourceType('terms')
            ->doRead($term->getKey())
            ->assertOk()
            ->assertFetchedOne($term)
            ->assertJsonSchema('schemas/term.show.json');
    }
}
