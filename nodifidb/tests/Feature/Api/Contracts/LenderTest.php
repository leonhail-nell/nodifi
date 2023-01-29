<?php

namespace Tests\Feature\Api\Contracts;

use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class LenderTest extends TenantedTestCase
{
    use MakesJsonApiRequests;

    protected function setUp(): void
    {
        parent::setUp();

        Passport::actingAs($this->resolveActor('admin'));
    }

    /** @test */
    public function it_returns_the_paginated_list_of_lenders()
    {
        $this
            ->withResourceType('lenders')
            ->doSearch()
            ->assertOk()
            ->assertJsonSchema('schemas/lender.index.json');
    }

    /** @test */
    public function it_checks_the_schema_format_of_a_single_lender()
    {
        /* @var \App\Models\Application\Lender $lender */
        $lender = FactoryHelpers::factory('lenders')->create();

        $this
            ->withResourceType('lenders')
            ->doRead($lender->getKey())
            ->assertOk()
            ->assertFetchedOne($lender)
            ->assertJsonSchema('schemas/lender.show.json');
    }
}
