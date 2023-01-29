<?php

namespace Tests\Feature\Api\Contracts;

use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class PartTest extends TenantedTestCase
{
    use MakesJsonApiRequests;

    protected function setUp(): void
    {
        parent::setUp();

        Passport::actingAs($this->resolveActor('admin'));
    }

    /** @test */
    public function it_returns_the_paginated_list_of_parts()
    {
        /** @var \App\Models\Application\Part $part */
        $part = FactoryHelpers::factory('parts', 2)->create();

        $this
            ->withResourceType('parts')
            ->doSearch()
            ->assertOk()
            ->assertFetchedMany($part)
            ->assertJsonSchema('schemas/part.index.json');
    }

    /** @test */
    public function it_checks_the_schema_format_of_a_single_part()
    {
        /* @var \App\Models\Application\Part $part */
        $part = FactoryHelpers::factory('parts')->create();

        $this
            ->withResourceType('parts')
            ->doRead($part->getKey())
            ->assertOk()
            ->assertFetchedOne($part)
            ->assertJsonSchema('schemas/part.show.json');
    }
}
