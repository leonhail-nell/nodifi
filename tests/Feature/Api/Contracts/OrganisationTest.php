<?php

namespace Tests\Feature\Api\Contracts;

use App\Models\Application\Organisation;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

class OrganisationTest extends TenantedTestCase
{
    use MakesJsonApiRequests;

    protected function setUp(): void
    {
        parent::setUp();

        Passport::actingAs($this->resolveActor('admin'));
    }

    /** @test */
    public function it_returns_the_paginated_list_of_organisations(): void
    {
        $this
            ->withResourceType('organisations')
            ->doSearch()
            ->assertOk()
            ->assertJsonSchema('schemas/organisation.index.json');
    }

    /** @test */
    public function it_checks_the_schema_format_of_a_single_organisation(): void
    {
        /** @var \App\Models\Application\Organisation $organisation */
        $organisation = Organisation::factory()->create([
            'slug' => 'my-organisation',
        ]);

        $this
            ->withResourceType('organisations')
            ->doRead($organisation->getKey())
            ->assertOk()
            ->assertFetchedOne($organisation)
            ->assertJsonSchema('schemas/organisation.show.json');
    }
}
