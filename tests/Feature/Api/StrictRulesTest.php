<?php

namespace Tests\Feature\Api;

use App\Box\Jobs\CreateFoldersForApplication;
use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\Group;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Database\Seeders\Tests\ValidationRulesTestSeeder;
use Illuminate\Support\Facades\Bus;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

class StrictRulesTest extends TenantedTestCase
{
    use MakesJsonApiRequests;

    protected function setUp(): void
    {
        parent::setUp();

        Passport::actingAs($this->resolveActor('admin'));
    }

    public static function assetDescriptionProvider(): array
    {
        return [
            'Empty string' => ['', 422],
            'Space only' => [' ', 422],
            'Spaces only' => ['  ', 422],
            'Null' => [null, 422],
        ];
    }

    public static function bankAccountNameProvider(): array
    {
        return [
            'Banco De Oro' => ['Banco De Oro', 201],
            'Security Bank' => ['Security Bank', 201],
            'Bank of Dyrynda' => ['Bank of Dyrynda', 422],
            'Null' => [null, 201],
        ];
    }

    public static function applicationCreateStatusProvider(): array
    {
        return [
            'Draft' => ['Draft', 201],
            'Status 1' => ['Status 1', 422],
            'Null' => [null, 201],
        ];
    }

    public static function applicationUpdateStatusProvider(): array
    {
        return [
            'Submitted' => ['Submitted', 200],
            'Status 2' => ['Status 2', 422],
            'Null' => [null, 200],
        ];
    }

    public static function applicationCreateStageProvider(): array
    {
        return [
            'Active' => ['Active', 201],
            'Stage 1' => ['Stage 1', 422],
            'Null' => [null, 201],
        ];
    }

    public static function applicationUpdateStageProvider(): array
    {
        return [
            'Submitting to Target' => ['Submitting to Target', 200],
            'Stage 2' => ['Stage 2', 422],
            'Null' => [null, 200],
        ];
    }

    public static function applicationTargetProvider(): array
    {
        return [
            'Assister' => ['Assister', 200],
            'Enemy Target Locked' => ['Enemy Target Locked', 422],
            'Null' => [null, 200],
        ];
    }

    public static function primaryCountryOfCitizenshipProvider(): array
    {
        return [
            'Korea, North' => ['Korea, North', 201],
            'Korea, South' => ['Korea, South', 201],
            'Non Existing' => ['Non Existing Value', 422],
            'Null' => [null, 201],
        ];
    }

    /**
     * @test
     *
     * @dataProvider assetDescriptionProvider
     */
    public function it_requires_an_asset_description_be_provided_when_creating(?string $description, int $status): void
    {
        $this
            ->withResourceType('assets')
            ->doCreate([
                'type' => 'assets',
                'attributes' => [
                    'asset-description' => $description,
                ],
            ])
            ->assertStatus($status);
    }

    /**
     * @test
     *
     * @dataProvider assetDescriptionProvider
     */
    public function it_requires_an_asset_description_be_provided_when_updating(?string $description, int $status): void
    {
        /** @var \App\Models\Application\Asset $asset */
        $asset = Asset::factory()->create();

        $this
            ->withResourceType('assets')
            ->doUpdate([
                'type' => 'assets',
                'id' => (string) $asset->getKey(),
                'attributes' => [
                    'asset-description' => $description,
                ],
            ])
            ->assertStatus($status);
    }

    /**
     * @test
     *
     * @dataProvider bankAccountNameProvider
     */
    public function it_requires_valid_bank_account_name_when_creating_an_asset(?string $name, int $status): void
    {
        $this->seed(ValidationRulesTestSeeder::class);

        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->create();

        $this
            ->withResourceType('assets')
            ->doCreate([
                'type' => 'assets',
                'attributes' => [
                    'asset-description' => 'My first asset',
                    'bank-account-name' => $name,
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

    /** @test */
    public function it_does_not_run_non_strict_validations_when_reading_an_asset(): void
    {
        /** @var \App\Models\Application\Asset $asset */
        $asset = Asset::factory()->create([
            'asset_description' => '',
        ]);

        $this
            ->withResourceType('assets')
            ->doRead($asset->getKey(), ['validate' => 1])
            ->assertOk();

        $this->assertSame(0, $asset->validations()->count());
    }

    /** @test */
    public function it_does_not_run_non_strict_validations_when_updating_an_asset(): void
    {
        /** @var \App\Models\Application\Asset $asset */
        $asset = Asset::factory()->create([
            'asset_description' => '',
        ]);

        $this
            ->withResourceType('assets')
            ->doUpdate([
                'type' => 'assets',
                'id' => (string) $asset->getKey(),
                'attributes' => [
                    'asset-description' => '',
                ],
            ], ['validate' => 1])
            ->assertStatus(422);

        $this->assertSame(0, $asset->validations()->count());
    }

    /**
     * @test
     *
     * @dataProvider applicationCreateStatusProvider
     */
    public function it_requires_valid_status_when_creating_an_application(?string $statusName, int $status): void
    {
        Bus::fake([
            CreateFoldersForApplication::class,
        ]);

        /** @var \App\Models\Application\Group $group */
        $group = Group::factory()->canOwnApplications()->create();

        $this
            ->withResourceType('applications')
            ->doCreate([
                'type' => 'applications',
                'attributes' => [
                    'status' => $statusName,
                ],
                'relationships' => [
                    'group' => [
                        'data' => [
                            'type' => 'groups',
                            'id' => (string) $group->getKey(),
                        ],
                    ],
                ],
            ])
            ->assertStatus($status);
    }

    /**
     * @test
     *
     * @dataProvider applicationUpdateStatusProvider
     */
    public function it_requires_valid_status_when_updating_an_application(?string $statusName, int $status): void
    {
        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->create();

        $this
            ->withResourceType('applications')
            ->doUpdate([
                'type' => 'applications',
                'id' => (string) $application->getKey(),
                'attributes' => [
                    'status' => $statusName,
                ],
            ])
            ->assertStatus($status);
    }

    /**
     * @test
     *
     * @dataProvider applicationCreateStageProvider
     */
    public function it_requires_valid_stage_when_creating_an_application(?string $stage, int $status): void
    {
        Bus::fake([
            CreateFoldersForApplication::class,
        ]);

        /** @var \App\Models\Application\Group $group */
        $group = Group::factory()->canOwnApplications()->create();

        $this
            ->withResourceType('applications')
            ->doCreate([
                'type' => 'applications',
                'attributes' => [
                    'stage' => $stage,
                ],
                'relationships' => [
                    'group' => [
                        'data' => [
                            'type' => 'groups',
                            'id' => (string) $group->getKey(),
                        ],
                    ],
                ],
            ])
            ->assertStatus($status);
    }

    /**
     * @test
     *
     * @dataProvider applicationUpdateStageProvider
     */
    public function it_requires_valid_stage_when_updating_an_application(?string $stage, int $status): void
    {
        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->create();

        $this
            ->withResourceType('applications')
            ->doUpdate([
                'type' => 'applications',
                'id' => (string) $application->getKey(),
                'attributes' => [
                    'stage' => $stage,
                ],
            ])
            ->assertStatus($status);
    }

    /**
     * @test
     *
     * @dataProvider applicationTargetProvider
     */
    public function it_requires_valid_target_when_updating_an_application(?string $target, int $status): void
    {
        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->create();

        $this
            ->withResourceType('applications')
            ->doUpdate([
                'type' => 'applications',
                'id' => (string) $application->getKey(),
                'attributes' => [
                    'target' => $target,
                ],
            ])
            ->assertStatus($status);
    }

    /**
     * @test
     *
     * @dataProvider primaryCountryOfCitizenshipProvider
     */
    public function it_validates_primary_country_of_citizenship_should_exists_in_country_enum(?string $name, int $statusCode): void
    {
        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->create();

        $this
            ->withResourceType('people')
            ->doCreate([
                'type' => 'people',
                'attributes' => [
                    'primary-country-of-citizenship' => $name,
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
            ->assertStatus($statusCode);
    }
}
