<?php

namespace Tests\Feature\Api;

use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;
use ValidationRulesTestSeeder;

class StrictRulesTest extends TenantedTestCase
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
     * @dataProvider assetDescriptionProvider
     */
    public function it_requires_an_asset_description_be_provided_when_creating(?string $description, int $status)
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
     * @dataProvider assetDescriptionProvider
     */
    public function it_requires_an_asset_description_be_provided_when_updating(?string $description, int $status)
    {
        /** @var \App\Models\Application\Asset $asset */
        $asset = FactoryHelpers::factory('assets')->create();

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
     * @dataProvider bankAccountNameProvider
     */
    public function it_requires_valid_bank_account_name_when_creating_an_asset(?string $name, int $status)
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->create();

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
    public function it_does_not_run_non_strict_validations_when_reading_an_asset()
    {
        /** @var \App\Models\Application\Asset $asset */
        $asset = FactoryHelpers::factory('assets')->create([
            'asset_description' => '',
        ]);

        $this
            ->withResourceType('assets')
            ->doRead($asset->getKey(), ['validate' => 1])
            ->assertOk();

        $this->assertSame(0, $asset->validations()->count());
    }

    /** @test */
    public function it_does_not_run_non_strict_validations_when_updating_an_asset()
    {
        /** @var \App\Models\Application\Asset $asset */
        $asset = FactoryHelpers::factory('assets')->create([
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
     * @dataProvider applicationCreateStatusProvider
     */
    public function it_requires_valid_status_when_creating_an_application(?string $statusName, int $status)
    {
        /** @var \App\Models\Application\Group $group */
        $group = FactoryHelpers::factory('groups')->state('can-own-applications')->create();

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
     * @dataProvider applicationUpdateStatusProvider
     */
    public function it_requires_valid_status_when_updating_an_application(?string $statusName, int $status)
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->create();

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
     * @dataProvider applicationCreateStageProvider
     */
    public function it_requires_valid_stage_when_creating_an_application(?string $stage, int $status)
    {
        /** @var \App\Models\Application\Group $group */
        $group = FactoryHelpers::factory('groups')->state('can-own-applications')->create();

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
     * @dataProvider applicationUpdateStageProvider
     */
    public function it_requires_valid_stage_when_updating_an_application(?string $stage, int $status)
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->create();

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
     * @dataProvider applicationCreateTargetProvider
     */
    public function it_requires_valid_target_when_creating_an_application(?string $target, int $status)
    {
        /** @var \App\Models\Application\Group $group */
        $group = FactoryHelpers::factory('groups')->state('can-own-applications')->create();

        $this
            ->withResourceType('applications')
            ->doCreate([
                'type' => 'applications',
                'attributes' => [
                    'target' => $target,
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
     * @dataProvider applicationUpdateTargetProvider
     */
    public function it_requires_valid_target_when_updating_an_application(?string $target, int $status)
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->create();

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

    public function assetDescriptionProvider()
    {
        return [
            'Empty string' => ['', 422],
            'Space only' => [' ', 422],
            'Spaces only' => ['  ', 422],
            'Null' => [null, 422],
        ];
    }

    public function bankAccountNameProvider()
    {
        return [
            'Banco De Oro' => ['Banco De Oro', 201],
            'Security Bank' => ['Security Bank', 201],
            'Bank of Dyrynda' => ['Bank of Dyrynda', 422],
            'Null' => [null, 201],
        ];
    }

    public function applicationCreateStatusProvider()
    {
        return [
            'Approved' => ['Approved', 201],
            'Review' => ['Review', 201],
            'Status 1' => ['Status 1', 422],
            'Null' => [null, 201],
        ];
    }

    public function applicationUpdateStatusProvider()
    {
        return [
            'Committed' => ['Committed', 200],
            'Submitted' => ['Submitted', 200],
            'Status 2' => ['Status 2', 422],
            'Null' => [null, 200],
        ];
    }

    public function applicationCreateStageProvider()
    {
        return [
            'Open' => ['Open', 201],
            'Waiting on Docs' => ['Waiting on Docs', 201],
            'Stage 1' => ['Stage 1', 422],
            'Null' => [null, 201],
        ];
    }

    public function applicationUpdateStageProvider()
    {
        return [
            'Ready for Submission' => ['Ready for Submission', 200],
            'Approved with Conditions' => ['Approved with Conditions', 200],
            'Stage 2' => ['Stage 2', 422],
            'Null' => [null, 200],
        ];
    }

    public function applicationCreateTargetProvider()
    {
        return [
            'Lender' => ['Lender', 201],
            'Target Locked' => ['Target Locked', 422],
            'Null' => [null, 201],
        ];
    }

    public function applicationUpdateTargetProvider()
    {
        return [
            'Assister' => ['Assister', 200],
            'Enemy Target' => ['Enemy Target', 422],
            'Null' => [null, 200],
        ];
    }
}
