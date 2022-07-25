<?php

namespace Tests\Unit;

use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;
use ValidationRulesTestSeeder;

class AssisterSubmissionTest extends TenantedTestCase
{
    use MakesJsonApiRequests;

    /** @var class-string[] */
    protected array $seeders = [
        ValidationRulesTestSeeder::class,
    ];

    protected function setUp(): void
    {
        parent::setUp();

        Passport::actingAs($this->resolveActor('admin'));
    }

    /**
     * @test
     * @dataProvider externalDataProvider
     */
    public function it_requires_an_external_data_in_array_format_when_creating(?array $externalData, int $status)
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->create();

        /** @var \App\Models\Application\Assister $assister */
        $assister = FactoryHelpers::factory('assisters')->create();

        $this
            ->withResourceType('assister-submissions')
            ->doCreate([
                'type' => 'assister-submissions',
                'attributes' => [
                    'external-data' => $externalData,
                ],
                'relationships' => [
                    'application' => [
                        'data' => [
                            'type' => 'applications',
                            'id' => (string) $application->getKey(),
                        ],
                    ],
                    'assister' => [
                        'data' => [
                            'type' => 'assisters',
                            'id' => (string) $assister->getKey(),
                        ],
                    ],
                ],
            ])
            ->assertStatus($status);
    }

    /**
     * @test
     * @dataProvider externalDataProviderUpdate
     */
    public function it_can_update_a_single_property_in_external_data(?array $externalData, int $status)
    {
        /** @var \App\Models\Application\AssisterSubmission $assisterSubmission */
        $assisterSubmission = FactoryHelpers::factory('assister-submissions')->create([
            'external_data' => ['test' => '123', 'hello' => 'world'],
        ]);

        $this
            ->withResourceType('assister-submissions')
            ->doUpdate([
                'type' => 'assister-submissions',
                'id' => (string) $assisterSubmission->getKey(),
                'attributes' => [
                    'external-data' => $externalData,
                ],
            ])
            ->assertStatus($status)
            ->assertJson([
                'data' => [
                    'attributes' => [
                        'external-data' => [
                            'hello' => 'world',
                        ],
                    ],
                ],
            ]);
    }

    /**
     * @test
     * @dataProvider externalDataNestedObjectUpdate
     */
    public function it_can_update_a_single_property_in_nested_object_in_external_data(?array $externalData, int $status)
    {
        /** @var \App\Models\Application\AssisterSubmission $assisterSubmission */
        $assisterSubmission = FactoryHelpers::factory('assister-submissions')->create([
            'external_data' => [
                'apple' => [
                    'taste' => 'sour',
                    'colour' => 'red',
                ],
                'banana' => 'yellow',
                'pear' => 'green',
            ],
        ]);

        $this
            ->withResourceType('assister-submissions')
            ->doUpdate([
                'type' => 'assister-submissions',
                'id' => (string) $assisterSubmission->getKey(),
                'attributes' => [
                    'external-data' => $externalData,
                ],
            ])
            ->assertStatus($status)
            ->assertJson([
                'data' => [
                    'attributes' => [
                        'external-data' => [
                            'apple' => [
                                'taste' => 'sour',
                            ],
                            'pear' => 'green',
                        ],
                    ],
                ],
            ]);
    }

    /** @test */
    public function it_can_return_a_json_object_from_external_data()
    {
        /** @var \App\Models\Application\AssisterSubmission $assisterSubmission */
        $assisterSubmission = FactoryHelpers::factory('assister-submissions')->create([
            'external_data' => ['test' => '123'],
        ]);
        $this
            ->withResourceType('assister-submissions')
            ->doRead($assisterSubmission->getKey())
            ->assertOk();

        $this->assertJson($assisterSubmission->getOriginal()['external_data'], $strict = false);
    }

    public function externalDataProvider()
    {
        return [
            'Array' => [['test' => '123'], 201],
            'Empty Array' => [[], 201],
        ];
    }

    public function externalDataProviderUpdate()
    {
        return [
            'Array' => [['test' => '456'], 200],
        ];
    }

    public function externalDataNestedObjectUpdate()
    {
        return [
            'Array' => [
                [
                    'apple' => [
                        'colour' => 'pink',
                    ],
                    'banana' => 'black',
                ], 200, ],
        ];
    }
}
