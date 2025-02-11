<?php

namespace Tests\Feature\Api\Resources\Fam;

use App\Http\Helpers\JsonApi\Resources;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Database\Seeders\Tests\ValidationRulesTestSeeder;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TenantedTestCase;

abstract class SubmissionResources extends TenantedTestCase
{
    use MakesJsonApiRequests;

    public string $submissionModel;

    public string $submissionResource;

    /** @var class-string[] */
    protected array $seeders = [
        ValidationRulesTestSeeder::class,
    ];

    protected function setUp(): void
    {
        parent::setUp();

        Passport::actingAs($this->resolveActor('admin'));
    }

    public static function externalDataProvider()
    {
        return [
            'Array' => [['test' => '123'], 201, ['test' => '123']],
            'Empty Array' => [[], 201, null],
            'Null' => [null, 201, null],
        ];
    }

    #[DataProvider('externalDataProvider')]
    #[Test]
    abstract public function it_requires_an_external_data_in_array_format_when_creating(
        ?array $externalData,
        int $status,
        ?array $returnedExternalData,
    );

    #[Test]
    public function it_can_update_a_single_property_in_nested_object_in_external_data(): void
    {
        $submission = $this->submissionModel::factory()->create([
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

    #[Test]
    public function it_can_return_a_json_object_from_external_data(): void
    {
        $submission = $this->submissionModel::factory()->create([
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

    #[Test]
    public function it_identifies_active_submissions(): void
    {
        $active = $this->submissionModel::factory()->active()->create();
        $inactive = $this->submissionModel::factory()->inactive()->create();

        $this->assertSame(1, Resources::getModel($this->submissionResource)->active()->count());

        $this->assertTrue(Resources::getModel($this->submissionResource)->active()->where('id', $active->id)->exists());
        $this->assertTrue(Resources::getModel($this->submissionResource)->active()->where('id', $inactive->id)->doesntExist());
    }
}
