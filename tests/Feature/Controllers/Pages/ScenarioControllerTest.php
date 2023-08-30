<?php

declare(strict_types=1);

namespace Tests\Feature\Controllers\Pages;

use App\Enums\NotificationType;
use App\Models\Application\Application;
use App\Models\Application\Group;
use Illuminate\Support\Facades\Event;
use Inertia\Testing\AssertableInertia;
use Tests\TenantedTestCase;

/**
 * @group Scenarios
 */
class ScenarioControllerTest extends TenantedTestCase
{
    public function setUp(): void
    {
        parent::setUp();

        Event::fake();

        Application::factory()->owned()->count(5)->create();
        Application::factory()->scenario()->owned()->count(5)->create();
        Application::factory()->scenario()->owned()->create()
            ->leads()
            ->first()
            ->update([
                'name' => 'foobarbaz',
            ]);
        Application::factory()
            ->scenario()
            ->create([
                'owner_user_id' => $this->resolveActor('admin')->id,
            ]);
    }

    /** @test */
    public function it_returns_scenarios_data()
    {
        $this
            ->actingAs($this->resolveActor('admin'))
            ->get(route('inertia.scenarios.index'))
            ->assertOk()
            ->assertInertiaHasPagination('scenarios')
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Scenarios/ListScenariosPage')
                ->has('scenarios.data', 7)
            );
    }

    /** @test */
    public function it_filters_scenarios_by_name()
    {
        $this
            ->actingAs($this->resolveActor('admin'))
            ->get(route('inertia.scenarios.index', [
                'filter' => 'bAz',
            ]))
            ->assertOk()
            ->assertInertiaHasPagination('scenarios')
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Scenarios/ListScenariosPage')
                ->has('scenarios.data', 1)
            );
    }

    /** @test */
    public function it_filters_scenarios_by_user()
    {
        $this
            ->actingAs($this->resolveActor('admin'))
            ->get(route('inertia.scenarios.index', [
                'user' => $this->resolveActor('admin')->id,
            ]))
            ->assertOk()
            ->assertInertiaHasPagination('scenarios')
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Scenarios/ListScenariosPage')
                ->has('scenarios.data', 1)
            );
    }

    /** @test */
    public function it_filters_scenarios_by_name_and_user()
    {
        Application::factory()->scenario()
            ->create([
                'owner_user_id' => $this->resolveActor('admin'),
            ])
            ->leads()
            ->first()
            ->update([
                'name' => 'foobarbaz',
            ]);

        $this
            ->actingAs($this->resolveActor('admin'))
            ->get(route('inertia.scenarios.index', [
                'user' => $this->resolveActor('admin')->id,
                'filter' => 'baz',
            ]))
            ->assertOk()
            ->assertInertiaHasPagination('scenarios')
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Scenarios/ListScenariosPage')
                ->has('scenarios.data', 1)
            );
    }

    /** @test */
    public function it_paginates_scenarios()
    {
        Application::factory()->scenario()->owned()->count(50)->create();

        $this
            ->actingAs($this->resolveActor('admin'))
            ->get(route('inertia.scenarios.index', [
                'page' => 2,
                'per_page' => 12,
            ]))
            ->assertOk()
            ->assertInertiaHasPagination('scenarios')
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Scenarios/ListScenariosPage')
                ->has('scenarios.data', 12)
            );
    }

    /** @test */
    public function it_returns_validation_errors_for_bad_requests()
    {
        $this
            ->actingAs($this->resolveActor('admin'))
            ->followingRedirects()
            ->get(route('inertia.scenarios.index', [
                'sort' => 'uh oh',
            ]))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Scenarios/ListScenariosPage')
                ->has('scenarios.data', 7)
            )
            ->assertInertiaHasPagination('scenarios')
            ->assertInertiaHasErrors('sort', 'order');
    }

    /** @test */
    public function it_doesnt_display_scenarios_for_unauthorised_users()
    {
        Application::factory()
            ->scenario()
            ->create([
                'owner_user_id' => $this->resolveActor('user')->id,
            ]);

        $this
            ->actingAs($this->resolveActor('user'))
            ->followingRedirects()
            ->get(route('inertia.scenarios.index', [
                'user' => $this->resolveActor('admin')->id,
            ]))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Scenarios/ListScenariosPage')
                ->has('scenarios.data', 1)
            )
            ->assertInertiaHasPagination('scenarios')
            ->assertInertiaHasErrors('user');
    }

    /**
     * @test
     */
    public function it_renders_the_create_scenario_page(): void
    {
        $this->actingAs($this->resolveActor('user'))
            ->get(route('inertia.scenarios.create'))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Scenarios/CreateScenarioPage')
                ->has('accessibleUsers')
            );
    }

    /**
     * @test
     */
    public function it_stores_a_consumer_scenario(): void
    {
        $user = $this->resolveActor('user');

        $this->actingAs($user)
            ->from(route('inertia.scenarios.create'))
            ->followingRedirects()
            ->post(route('inertia.scenarios.store'), [
                'type' => 'Consumer',
                'owner' => $user->id,
                'group' => $user->groups->first()->id,
                'name' => 'Test Consumer Scenario',
                'description' => 'This is the desciption for a test scenario.',
                'strengths' => 'The strengths for a test scenario.',
                'concerns' => 'Concerns for a test scenario.',
                'notes' => 'Notes for a test scenario.',
            ])
            ->assertOk()
            ->assertInertiaHasNotification(NotificationType::Success)
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Scenarios/CreateScenarioPage')
            );

        $this->assertCount(8, Application::scenarios()->get());
    }

    /**
     * @test
     */
    public function it_stores_a_commercial_scenario(): void
    {
        $user = $this->resolveActor('user');

        $this->actingAs($user)
            ->from(route('inertia.scenarios.create'))
            ->followingRedirects()
            ->post(route('inertia.scenarios.store'), [
                'type' => 'Commercial',
                'owner' => $user->id,
                'group' => $user->groups->first()->id,
                'name' => 'Test Commercial Scenario',
                'description' => 'This is the desciption for a test scenario.',
                'strengths' => 'The strengths for a test scenario.',
                'concerns' => 'Concerns for a test scenario.',
                'notes' => 'Notes for a test scenario.',
                'financialsAvailable' => 'The available finances for a test scenario.',
                'abn' => '81 670 317 692',
                'gst' => true,
            ])
            ->assertOk()
            ->assertInertiaHasNotification(NotificationType::Success)
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Scenarios/CreateScenarioPage')
            );

        $this->assertCount(8, Application::scenarios()->get());
    }

    /**
     * @test
     */
    public function it_stores_a_commercial_scenario_without_business_data(): void
    {
        $user = $this->resolveActor('user');

        $this->actingAs($user)
            ->from(route('inertia.scenarios.create'))
            ->followingRedirects()
            ->post(route('inertia.scenarios.store'), [
                'type' => 'Commercial',
                'owner' => $user->id,
                'group' => $user->groups->first()->id,
                'name' => 'Test Commercial Scenario',
                'description' => 'This is the desciption for a test scenario.',
                'strengths' => 'The strengths for a test scenario.',
                'concerns' => 'Concerns for a test scenario.',
                'notes' => 'Notes for a test scenario.',
            ])
            ->assertOk()
            ->assertInertiaHasNotification(NotificationType::Success)
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Scenarios/CreateScenarioPage')
            );

        $this->assertCount(8, Application::scenarios()->get());
    }

    /**
     * @test
     *
     * @dataProvider itReturnsValidationErrorsWhenStoringAScenario
     */
    public function it_returns_validation_errors_when_storing_a_scenario(array $payload, array $errors): void
    {
        $user = $this->resolveActor('admin');

        $this->actingAs($user)
            ->from(route('inertia.scenarios.create'))
            ->followingRedirects()
            ->post(route('inertia.scenarios.store'), $payload)
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Scenarios/CreateScenarioPage')
            )
            ->assertInertiaHasErrors(...$errors);

        $this->assertCount(7, Application::scenarios()->get());
    }

    /**
     * @test
     */
    public function it_returns_auth_errors_when_storing_a_scenario_with_incorrect_group(): void
    {
        $user = $this->resolveActor('user');

        $this->actingAs($user)
            ->from(route('inertia.scenarios.create'))
            ->followingRedirects()
            ->post(route('inertia.scenarios.store'), [
                'type' => 'Consumer',
                'owner' => $user->id,
                'group' => Group::factory()->create()->id,
                'name' => 'Test Consumer Scenario',
                'description' => 'This is the desciption for a test scenario.',
                'strengths' => 'The strengths for a test scenario.',
                'concerns' => 'Concerns for a test scenario.',
                'notes' => 'Notes for a test scenario.',
            ])
            ->assertForbidden();
    }

    /**
     * @test
     */
    public function it_returns_auth_errors_when_storing_a_scenario_with_incorrect_user(): void
    {
        $user = $this->resolveActor('user');

        $this->actingAs($user)
            ->from(route('inertia.scenarios.create'))
            ->followingRedirects()
            ->post(route('inertia.scenarios.store'), [
                'type' => 'Consumer',
                'owner' => $this->resolveActor('admin')->id,
                'group' => $user->groups->first()->id,
                'name' => 'Test Consumer Scenario',
                'description' => 'This is the desciption for a test scenario.',
                'strengths' => 'The strengths for a test scenario.',
                'concerns' => 'Concerns for a test scenario.',
                'notes' => 'Notes for a test scenario.',
            ])
            ->assertForbidden();
    }

    public function itReturnsValidationErrorsWhenStoringAScenario(): iterable
    {
        yield 'invalid name' => [
            [
                'type' => 'Commercial',
                'owner' => 1,
                'group' => 1,
                'name' => '',
                'description' => 'This is the desciption for a test scenario.',
                'strengths' => 'The strengths for a test scenario.',
                'concerns' => 'Concerns for a test scenario.',
                'notes' => 'Notes for a test scenario.',
                'financialsAvailable' => 'The available finances for a test scenario.',
                'abn' => '81 670 317 692',
                'gst' => true,
            ], [
                'name',
            ],
        ];

        yield 'no name' => [
            [
                'type' => 'Commercial',
                'owner' => 1,
                'group' => 1,
                'description' => 'This is the desciption for a test scenario.',
                'strengths' => 'The strengths for a test scenario.',
                'concerns' => 'Concerns for a test scenario.',
                'notes' => 'Notes for a test scenario.',
                'financialsAvailable' => 'The available finances for a test scenario.',
                'abn' => '81 670 317 692',
                'gst' => true,
            ], [
                'name',
            ],
        ];

        yield 'invalid abn' => [
            [
                'type' => 'Commercial',
                'owner' => 1,
                'group' => 1,
                'name' => 'Test Commercial Scenario',
                'description' => 'This is the desciption for a test scenario.',
                'strengths' => 'The strengths for a test scenario.',
                'concerns' => 'Concerns for a test scenario.',
                'notes' => 'Notes for a test scenario.',
                'financialsAvailable' => 'The available finances for a test scenario.',
                'abn' => '71 670 317 692',
                'gst' => true,
            ], [
                'abn',
            ],
        ];

        yield 'invalid gst' => [
            [
                'type' => 'Commercial',
                'owner' => 1,
                'group' => 1,
                'name' => 'Test Commercial Scenario',
                'description' => 'This is the desciption for a test scenario.',
                'strengths' => 'The strengths for a test scenario.',
                'concerns' => 'Concerns for a test scenario.',
                'notes' => 'Notes for a test scenario.',
                'financialsAvailable' => 'The available finances for a test scenario.',
                'abn' => '81 670 317 692',
                'gst' => 'true',
            ], [
                'gst',
            ],
        ];

        yield 'invalid financialsAvailable' => [
            [
                'type' => 'Commercial',
                'owner' => 1,
                'group' => 1,
                'name' => 'Test Commercial Scenario',
                'description' => 'This is the desciption for a test scenario.',
                'strengths' => 'The strengths for a test scenario.',
                'concerns' => 'Concerns for a test scenario.',
                'notes' => 'Notes for a test scenario.',
                'financialsAvailable' => 1,
                'abn' => '81 670 317 692',
                'gst' => true,
            ], [
                'financialsAvailable',
            ],
        ];

        yield 'invalid description' => [
            [
                'type' => 'Commercial',
                'owner' => 1,
                'group' => 1,
                'name' => 'Test Commercial Scenario',
                'description' => '',
                'strengths' => 'The strengths for a test scenario.',
                'concerns' => 'Concerns for a test scenario.',
                'notes' => 'Notes for a test scenario.',
                'financialsAvailable' => 'The available finances for a test scenario.',
                'abn' => '81 670 317 692',
                'gst' => true,
            ], [
                'description',
            ],
        ];

        yield 'no description' => [
            [
                'type' => 'Commercial',
                'owner' => 1,
                'group' => 1,
                'name' => 'Test Commercial Scenario',
                'strengths' => 'The strengths for a test scenario.',
                'concerns' => 'Concerns for a test scenario.',
                'notes' => 'Notes for a test scenario.',
                'financialsAvailable' => 'The available finances for a test scenario.',
                'abn' => '81 670 317 692',
                'gst' => true,
            ], [
                'description',
            ],
        ];

        yield 'invalid strengths' => [
            [
                'type' => 'Commercial',
                'owner' => 1,
                'group' => 1,
                'name' => 'Test Commercial Scenario',
                'description' => 'This is the desciption for a test scenario.',
                'strengths' => '',
                'concerns' => 'Concerns for a test scenario.',
                'notes' => 'Notes for a test scenario.',
                'financialsAvailable' => 'The available finances for a test scenario.',
                'abn' => '81 670 317 692',
                'gst' => true,
            ], [
                'strengths',
            ],
        ];

        yield 'no strengths' => [
            [
                'type' => 'Commercial',
                'owner' => 1,
                'group' => 1,
                'name' => 'Test Commercial Scenario',
                'description' => 'This is the desciption for a test scenario.',
                'concerns' => 'Concerns for a test scenario.',
                'notes' => 'Notes for a test scenario.',
                'financialsAvailable' => 'The available finances for a test scenario.',
                'abn' => '81 670 317 692',
                'gst' => true,
            ], [
                'strengths',
            ],
        ];

        yield 'invalid concerns' => [
            [
                'type' => 'Commercial',
                'owner' => 1,
                'group' => 1,
                'name' => 'Test Commercial Scenario',
                'description' => 'This is the desciption for a test scenario.',
                'strengths' => 'The strengths for a test scenario.',
                'concerns' => '',
                'notes' => 'Notes for a test scenario.',
                'financialsAvailable' => 'The available finances for a test scenario.',
                'abn' => '81 670 317 692',
                'gst' => true,
            ], [
                'concerns',
            ],
        ];

        yield 'no concerns' => [
            [
                'type' => 'Commercial',
                'owner' => 1,
                'group' => 1,
                'name' => 'Test Commercial Scenario',
                'description' => 'This is the desciption for a test scenario.',
                'strengths' => 'The strengths for a test scenario.',
                'notes' => 'Notes for a test scenario.',
                'financialsAvailable' => 'The available finances for a test scenario.',
                'abn' => '81 670 317 692',
                'gst' => true,
            ], [
                'concerns',
            ],
        ];

        yield 'invalid notes' => [
            [
                'type' => 'Commercial',
                'owner' => 1,
                'group' => 1,
                'name' => 'Test Commercial Scenario',
                'description' => 'This is the desciption for a test scenario.',
                'strengths' => 'The strengths for a test scenario.',
                'concerns' => 'Concerns for a test scenario.',
                'notes' => '',
                'financialsAvailable' => 'The available finances for a test scenario.',
                'abn' => '81 670 317 692',
                'gst' => true,
            ], [
                'notes',
            ],
        ];

        yield 'no notes' => [
            [
                'type' => 'Commercial',
                'owner' => 1,
                'group' => 1,
                'name' => 'Test Commercial Scenario',
                'description' => 'This is the desciption for a test scenario.',
                'strengths' => 'The strengths for a test scenario.',
                'concerns' => 'Concerns for a test scenario.',
                'notes' => '',
                'financialsAvailable' => 'The available finances for a test scenario.',
                'abn' => '81 670 317 692',
                'gst' => true,
            ], [
                'notes',
            ],
        ];

        yield 'invalid type' => [
            [
                'type' => 'Commercial Loan',
                'owner' => 1,
                'group' => 1,
                'name' => 'Test Commercial Scenario',
                'description' => 'This is the desciption for a test scenario.',
                'strengths' => 'The strengths for a test scenario.',
                'concerns' => 'Concerns for a test scenario.',
                'notes' => 'Notes for scenario.',
                'financialsAvailable' => 'The available finances for a test scenario.',
                'abn' => '81 670 317 692',
                'gst' => true,
            ], [
                'type',
            ],
        ];

        yield 'no type' => [
            [
                'owner' => 1,
                'group' => 1,
                'name' => 'Test Commercial Scenario',
                'description' => 'This is the desciption for a test scenario.',
                'strengths' => 'The strengths for a test scenario.',
                'concerns' => 'Concerns for a test scenario.',
                'notes' => 'Notes for scenario.',
                'financialsAvailable' => 'The available finances for a test scenario.',
                'abn' => '81 670 317 692',
                'gst' => true,
            ], [
                'type',
            ],
        ];
    }
}
