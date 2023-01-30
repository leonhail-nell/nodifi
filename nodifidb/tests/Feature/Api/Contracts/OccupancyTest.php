<?php

namespace Tests\Feature\Api\Contracts;

use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class OccupancyTest extends TenantedTestCase
{
    use MakesJsonApiRequests;

    protected function setUp(): void
    {
        parent::setUp();

        Passport::actingAs($this->resolveActor('admin'));
    }

    /** @test */
    public function it_returns_the_paginated_list_of_occupancies()
    {
        /** @var \App\Models\Application\Occupancy $occupancy */
        $occupancy = FactoryHelpers::factory('occupancies', 2)->state('owner-occupied')->create();

        $this
            ->withResourceType('occupancies')
            ->doSearch()
            ->assertOk()
            ->assertFetchedMany($occupancy)
            ->assertJsonSchema('schemas/occupancy.index.json');
    }

    /**
     * @test
     *
     * @dataProvider residentialSituationProvider
     */
    public function it_sets_valid_residential_situation_enum_values(?string $residentialSituation)
    {
        /* @var \App\Models\Application\Occupancy $occupancy */
        $occupancy = FactoryHelpers::factory('occupancies')->state('owner-occupied')->create([
            'residential_situation' => $residentialSituation,
        ]);

        $this
            ->withResourceType('occupancies')
            ->doRead($occupancy->getKey())
            ->assertOk()
            ->assertFetchedOne($occupancy)
            ->assertJsonSchema('schemas/occupancy.show.json');
    }

    /**
     * @test
     *
     * @dataProvider residentialCategoryProvider
     */
    public function it_sets_valid_residential_category_enum_values(?string $residentialCategory)
    {
        /* @var \App\Models\Application\Occupancy $occupancy */
        $occupancy = FactoryHelpers::factory('occupancies')->create([
            'residential_category' => $residentialCategory,
        ]);

        $this
            ->withResourceType('occupancies')
            ->doRead($occupancy->getKey())
            ->assertOk()
            ->assertFetchedOne($occupancy)
            ->assertJsonSchema('schemas/occupancy.show.json');
    }

    /**
     * @test
     *
     * @dataProvider occupancySituationProvider
     */
    public function it_sets_valid_occupancy_situation_enum_values(?string $occupancySituation)
    {
        /* @var \App\Models\Application\Occupancy $occupancy */
        $occupancy = FactoryHelpers::factory('occupancies')->state('owner-occupied')->create([
            'occupancy_situation' => $occupancySituation,
        ]);

        $this
            ->withResourceType('occupancies')
            ->doRead($occupancy->getKey())
            ->assertOk()
            ->assertFetchedOne($occupancy)
            ->assertJsonSchema('schemas/occupancy.show.json');
    }

    /**
     * @test
     *
     * @dataProvider invalidDataProvider
     */
    public function it_identifies_the_invalid_residential_situation_enum_values(?string $residentialSituation, int $status)
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->create();
        $this
            ->withResourceType('occupancies')
            ->doCreate([
                'type' => 'occupancies',
                'attributes' => [
                    'start-date' => '2012-02-01',
                    'end-date' => '2016-01-01',
                    'residential-situation' => $residentialSituation,
                    'residential-category' => 'Renting',
                    'occupancy-situation' => 'Previous',
                    'estimated-term-in-months' => 10,
                ],
                'relationships' => [
                    'application' => [
                        'data' => [
                            'type' => 'applications',
                            'id' => (string) $application->getKey(),
                        ],
                    ],
                ],
            ])
            ->assertStatus($status);
    }

    /**
     * @test
     *
     * @dataProvider invalidDataProvider
     */
    public function it_identifies_the_invalid_residential_category_enum_values(?string $residentialCategory, int $status)
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->create();
        $this
            ->withResourceType('occupancies')
            ->doCreate([
                'type' => 'occupancies',
                'attributes' => [
                    'start-date' => '2012-02-01',
                    'end-date' => '2016-01-01',
                    'residential-situation' => 'Renter - Agent',
                    'residential-category' => $residentialCategory,
                    'occupancy-situation' => 'Previous',
                    'estimated-term-in-months' => 10,
                ],
                'relationships' => [
                    'application' => [
                        'data' => [
                            'type' => 'applications',
                            'id' => (string) $application->getKey(),
                        ],
                    ],
                ],
            ])
            ->assertStatus($status);
    }

    /**
     * @test
     *
     * @dataProvider invalidDataProvider
     */
    public function it_identifies_the_invalid_occupancy_situation_enum_values(?string $occupancySituation, int $status)
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->create();
        $this
            ->withResourceType('occupancies')
            ->doCreate([
                'type' => 'occupancies',
                'attributes' => [
                    'start-date' => '2012-02-01',
                    'end-date' => '2016-01-01',
                    'residential-situation' => 'Renter - Agent',
                    'residential-category' => 'Renting',
                    'occupancy-situation' => $occupancySituation,
                    'estimated-term-in-months' => 10,
                ],
                'relationships' => [
                    'application' => [
                        'data' => [
                            'type' => 'applications',
                            'id' => (string) $application->getKey(),
                        ],
                    ],
                ],
            ])
            ->assertStatus($status);
    }

    public function residentialSituationProvider(): iterable
    {
        yield 'Boarder' => ['Boarder'];
        yield 'Employer Provided' => ['Employer Provided'];
        yield 'Living With Parents' => ['Living With Parents'];
        yield 'Mortgage - Owner Occupied' => ['Mortgage - Owner Occupied'];
        yield 'Own Outright' => ['Own Outright'];
        yield 'Renter - Agent' => ['Renter - Agent'];
        yield 'Renter - Private' => ['Renter - Private'];
        yield 'Null' => [null];
    }

    public function residentialCategoryProvider(): iterable
    {
        yield 'Renting' => ['Renting'];
        yield 'Owner Occupied' => ['Owner Occupied'];
        yield 'Other' => ['Other'];
        yield 'Null' => [null];
    }

    public function occupancySituationProvider(): iterable
    {
        yield 'Current' => ['Current'];
        yield 'Previous' => ['Previous'];
        yield 'Null' => [null];
    }

    public function invalidDataProvider()
    {
        return [
            'Invalid' => ['Invalid', 422],
        ];
    }
}
