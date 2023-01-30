<?php

namespace Tests\Feature\Api\Resources\FAM;

use App\Http\Helpers\JsonApi\Resources;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class OccupancyResourceTest extends TenantedTestCase
{
    use MakesJsonApiRequests;

    protected function setUp(): void
    {
        parent::setUp();

        Passport::actingAs($this->resolveActor('admin'));
    }

    /** @test */
    public function it_can_create_a_occupancy_resource()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->create();

        $this
            ->withResourceType('occupancies')
            ->doCreate([
                'type' => 'occupancies',
                'attributes' => [
                    'start-date' => '2023-01-24',
                    'end-date' => '2023-01-24',
                    'residential-situation' => 'Renter - Private',
                    'residential-category' => 'Renting',
                    'occupancy-situation' => 'Previous',
                    'estimated-term-in-months' => 10,
                    'lender-pepper-is-mailing-residential' => 1,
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
            ->assertStatus(201);

        $this->assertTrue(Resources::getModel('occupancies')->exists());
    }

    /** @test */
    public function it_can_update_occupancy_resource()
    {
        $occupancy = FactoryHelpers::factory('occupancies')->state('with-application')->create();

        $this
            ->withResourceType('occupancies')
            ->doUpdate([
                'type' => 'occupancies',
                'id' => (string) $occupancy->getKey(),
                'attributes' => [
                    'residential-situation' => 'Renter - Private',
                    'residential-category' => 'Renting',
                ],
            ])
            ->assertOk()
            ->assertJson([
                'data' => [
                    'attributes' => [
                        'residential-situation' => 'Renter - Private',
                        'residential-category' => 'Renting',
                    ],
                ],
            ]);
    }

    /** @test */
    public function it_can_delete_any_occupancy()
    {
        $occupancy = FactoryHelpers::factory('occupancies')->state('with-application')->create();

        $this
            ->withResourceType('occupancies')
            ->doDelete($occupancy->getKey())
            ->assertStatus(204);
    }

    /**
     * @test
     *
     * @dataProvider residentialSituationDataProvider
     */
    public function it_will_check_the_valid_residential_situation_enum_values(?string $residentialSituation, int $status)
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->create();
        $this
            ->withResourceType('occupancies')
            ->doCreate([
                'type' => 'occupancies',
                'attributes' => [
                    'residential-situation' => $residentialSituation,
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
     * @dataProvider residentialCategoryDataProvider
     */
    public function it_will_check_the_valid_residential_category_enum_values(?string $residentialCategory, int $status)
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->create();
        $this
            ->withResourceType('occupancies')
            ->doCreate([
                'type' => 'occupancies',
                'attributes' => [
                    'residential-category' => $residentialCategory,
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
     * @dataProvider occupancySituationDataProvider
     */
    public function it_will_check_the_valid_occupancy_situation_enum_values(?string $occupancySituation, int $status)
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->create();
        $this
            ->withResourceType('occupancies')
            ->doCreate([
                'type' => 'occupancies',
                'attributes' => [
                    'occupancy-situation' => $occupancySituation,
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

    public function residentialSituationDataProvider()
    {
        return [
            'Boarder' => ['Boarder', 201],
            'Employer Provided' => ['Employer Provided', 201],
            'Living With Parents' => ['Living With Parents', 201],
            'Mortgage - Owner Occupied' => ['Mortgage - Owner Occupied', 201],
            'Own Outright' => ['Own Outright', 201],
            'Renter - Agent' => ['Renter - Agent', 201],
            'Renter - Private' => ['Renter - Private', 201],
            'Invalid' => ['Invalid', 422],
            'Null' => [null, 201],
        ];
    }

    public function residentialCategoryDataProvider()
    {
        return [
            'Renting' => ['Renting', 201],
            'Owner Occupied' => ['Owner Occupied', 201],
            'Other' => ['Other', 201],
            'Invalid' => ['Invalid', 422],
            'Null' => [null, 201],
        ];
    }

    public function occupancySituationDataProvider()
    {
        return [
            'Current' => ['Current', 201],
            'Previous' => ['Previous', 201],
            'Invalid' => ['Invalid', 422],
            'Null' => [null, 201],
        ];
    }
}
