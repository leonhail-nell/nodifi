<?php

namespace Tests\Feature\Api\Contracts;

use App\Models\Application\Kind;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

class KindTest extends TenantedTestCase
{
    use MakesJsonApiRequests;

    protected function setUp(): void
    {
        parent::setUp();

        Passport::actingAs($this->resolveActor('admin'));
    }

    /** @test */
    public function it_returns_the_paginated_list_of_kinds(): void
    {
        $this
            ->withResourceType('kinds')
            ->doSearch()
            ->assertOk()
            ->assertJsonSchema('schemas/kind.index.json');
    }

    /** @test */
    public function it_checks_the_schema_format_of_a_single_kind(): void
    {
        /** @var \App\Models\Application\Kind $kind */
        $kind = Kind::factory()->create();

        $this
            ->withResourceType('kinds')
            ->doRead($kind->getKey())
            ->assertOk()
            ->assertFetchedOne($kind)
            ->assertJsonSchema('schemas/kind.show.json');
    }
}
