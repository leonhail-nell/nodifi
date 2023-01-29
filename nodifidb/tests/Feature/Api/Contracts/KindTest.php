<?php

namespace Tests\Feature\Api\Contracts;

use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use Tests\Concerns\FactoryHelpers;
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
    public function it_returns_the_paginated_list_of_kinds()
    {
        $this
            ->withResourceType('kinds')
            ->doSearch()
            ->assertOk()
            ->assertJsonSchema('schemas/kind.index.json');
    }

    /** @test */
    public function it_checks_the_schema_format_of_a_single_kind()
    {
        /* @var \App\Models\Application\Kind $kind */
        $kind = FactoryHelpers::factory('kinds')->create();

        $this
            ->withResourceType('kinds')
            ->doRead($kind->getKey())
            ->assertOk()
            ->assertFetchedOne($kind)
            ->assertJsonSchema('schemas/kind.show.json');
    }
}
