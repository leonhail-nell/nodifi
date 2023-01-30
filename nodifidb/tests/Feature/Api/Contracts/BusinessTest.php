<?php

namespace Tests\Feature\Api\Contracts;

use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class BusinessTest extends TenantedTestCase
{
    use MakesJsonApiRequests;

    protected function setUp(): void
    {
        parent::setUp();

        Passport::actingAs($this->resolveActor('admin'));
    }

    /** @test */
    public function it_returns_the_paginated_list_of_businesses()
    {
        /** @var \App\Models\Application\Business $business */
        $business = FactoryHelpers::factory('businesses', 2)->create();

        $this
            ->withResourceType('businesses')
            ->doSearch()
            ->assertOk()
            ->assertFetchedMany($business)
            ->assertJsonSchema('schemas/business.index.json');
    }

    /** @test */
    public function it_checks_the_schema_format_of_a_single_business()
    {
        /* @var \App\Models\Application\Business $business */
        $business = FactoryHelpers::factory('businesses')->create();

        $this
            ->withResourceType('businesses')
            ->doRead($business->getKey())
            ->assertOk()
            ->assertFetchedOne($business)
            ->assertJsonSchema('schemas/business.show.json');
    }

    /**
     * @test
     *
     * @dataProvider booleanDataProvider
     */
    public function it_sets_valid_for_gst_registered_enum_values(?string $boolean)
    {
        /* @var \App\Models\Application\Business $business */
        $business = FactoryHelpers::factory('businesses')->create([
            'gst_registered' => $boolean,
        ]);

        $this
            ->withResourceType('businesses')
            ->doRead($business->getKey())
            ->assertOk()
            ->assertFetchedOne($business)
            ->assertJsonSchema('schemas/business.show.json');
    }

    /**
     * @test
     *
     * @dataProvider booleanDataProvider
     */
    public function it_sets_valid_for_deposit_available_enum_values(?string $boolean)
    {
        /* @var \App\Models\Application\Business $business */
        $business = FactoryHelpers::factory('businesses')->create([
            'deposit_available' => $boolean,
        ]);

        $this
            ->withResourceType('businesses')
            ->doRead($business->getKey())
            ->assertOk()
            ->assertFetchedOne($business)
            ->assertJsonSchema('schemas/business.show.json');
    }

    /**
     * @test
     *
     * @dataProvider booleanDataProvider
     */
    public function it_sets_valid_for_last_tax_return_available_enum_values(?string $boolean)
    {
        /* @var \App\Models\Application\Business $business */
        $business = FactoryHelpers::factory('businesses')->create([
            'last_tax_return_available' => $boolean,
        ]);

        $this
            ->withResourceType('businesses')
            ->doRead($business->getKey())
            ->assertOk()
            ->assertFetchedOne($business)
            ->assertJsonSchema('schemas/business.show.json');
    }

    /**
     * @test
     *
     * @dataProvider booleanDataProvider
     */
    public function it_sets_valid_for_cash_flow_forecast_available_enum_values(?string $boolean)
    {
        /* @var \App\Models\Application\Business $business */
        $business = FactoryHelpers::factory('businesses')->create([
            'cash_flow_forecast_available' => $boolean,
        ]);

        $this
            ->withResourceType('businesses')
            ->doRead($business->getKey())
            ->assertOk()
            ->assertFetchedOne($business)
            ->assertJsonSchema('schemas/business.show.json');
    }

    public function booleanDataProvider(): iterable
    {
        yield 'Yes' => ['Yes'];
        yield 'No' => ['No'];
        yield 'Null' => [null];
    }
}
