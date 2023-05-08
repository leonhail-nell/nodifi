<?php

namespace Tests\Feature\Api\Contracts;

use App\Models\Application\Application;
use App\Models\Application\Occupancy;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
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
    public function it_returns_the_paginated_list_of_occupancies(): void
    {
        /** @var \App\Models\Application\Occupancy $occupancy */
        $occupancy = Occupancy::factory()->times(2)->ownerOccupied()->create();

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
    public function it_sets_valid_residential_situation_enum_values(?string $residentialSituation): void
    {
        /** @var \App\Models\Application\Occupancy $occupancy */
        $occupancy = Occupancy::factory()->ownerOccupied()->create([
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
    public function it_sets_valid_residential_category_enum_values(?string $residentialCategory): void
    {
        /** @var \App\Models\Application\Occupancy $occupancy */
        $occupancy = Occupancy::factory()->create([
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
    public function it_sets_valid_occupancy_situation_enum_values(?string $occupancySituation): void
    {
        /** @var \App\Models\Application\Occupancy $occupancy */
        $occupancy = Occupancy::factory()->ownerOccupied()->create([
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
    public function it_identifies_the_invalid_residential_situation_enum_values(?string $residentialSituation, int $status): void
    {
        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->create();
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
    public function it_identifies_the_invalid_residential_category_enum_values(?string $residentialCategory, int $status): void
    {
        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->create();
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
    public function it_identifies_the_invalid_occupancy_situation_enum_values(?string $occupancySituation, int $status): void
    {
        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->create();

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

    public function invalidDataProvider(): array
    {
        return [
            'Invalid' => ['Invalid', 422],
        ];
    }
}
