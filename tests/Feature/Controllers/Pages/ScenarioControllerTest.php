<?php

declare(strict_types=1);

namespace Tests\Feature\Controllers\Pages;

use App\Models\Application\Application;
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
}
