<?php

namespace Tests\Feature\Api\Resources\FAM;

use ValidationRulesTestSeeder;
use Tests\TenantedTestCase;
use Tests\Concerns\FactoryHelpers;
use Laravel\Passport\Passport;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use App\Http\Helpers\JsonApi\Resources;

abstract class SubmissionResourcesTest extends TenantedTestCase
{
    use MakesJsonApiRequests;

    /** @var class-string[] */
    protected array $seeders = [
        ValidationRulesTestSeeder::class,
    ];
    
    public string $submissionResource;

    protected function setUp(): void
    {
        parent::setUp();

        Passport::actingAs($this->resolveActor('admin'));
    }
    
    /**
     * @test
     * @dataProvider externalDataProvider
     */
    abstract public function it_requires_an_external_data_in_array_format_when_creating(
        ?array $externalData,
        int $status,
        ?array $returnedExternalData
    );

    /** @test */
    public function it_can_update_a_single_property_in_nested_object_in_external_data()
    {
        
        $submission = FactoryHelpers::factory($this->submissionResource)->create([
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
            ->withResourceType($this->submissionResource)
            ->doUpdate([
                'type' => $this->submissionResource,
                'id' => (string) $submission->getKey(),
                'attributes' => [
                    'external-data' => [
                        'apple' => [
                            'colour' => 'pink',
                        ],
                        'banana' => 'black',
                    ],
                ],
            ])
            ->assertOk()
            ->assertJson([
                'data' => [
                    'attributes' => [
                        'external-data' => [
                            'apple' => [
                                'taste' => 'sour',
                                'colour' => 'pink',
                            ],
                            'banana' => 'black',
                            'pear' => 'green',
                        ],
                    ],
                ],
            ]);
    }

    /** @test */
    public function it_can_return_a_json_object_from_external_data()
    {
        
        $submission = FactoryHelpers::factory($this->submissionResource)->create([
            'external_data' => ['test' => '123'],
        ]);
        $this
            ->withResourceType($this->submissionResource)
            ->doRead($submission->getKey())
            ->assertOk()
            ->assertJson([
                'data' => [
                    'attributes' => [
                        'external-data' => [
                            'test' => 123,
                        ],
                    ],
                ],
            ]);
    }
    
    /** @test */
    public function it_identifies_active_submissions()
    {
        $active = FactoryHelpers::factory($this->submissionResource)->state('active')->create();
        $inactive = FactoryHelpers::factory($this->submissionResource)->state('inactive')->create();
        
        $this->assertSame(1, Resources::getModel($this->submissionResource)->active()->count());

        $this->assertTrue(Resources::getModel($this->submissionResource)->active()->where('id', $active->id)->exists());
        $this->assertTrue(Resources::getModel($this->submissionResource)->active()->where('id', $inactive->id)->doesntExist());
    }

    public function externalDataProvider()
    {
        return [
            'Array' => [['test' => '123'], 201, ['test' => '123']],
            'Empty Array' => [[], 201, null],
            'Null' => [null, 201, null],
        ];
    }
}
