<?php

declare(strict_types=1);

namespace Tests\Feature\Controllers\Pages;

use App\Models\Application\Application;
use Inertia\Testing\AssertableInertia;
use Tests\TenantedTestCase;

/**
 * @group Applications
 */
class ApplicationControllerTest extends TenantedTestCase
{
    protected string $paginatedDataKey = 'applications';

    protected array $paginatedDataFields = [
        'id',
        'ownerUsername',
        'ownerFirstName',
        'ownerLastName',
        'ownerName',
        'name',
        'type',
        'referralType',
        'referralNumber',
        'activeLender',
        'edited',
        'status',
        'stage',
        'target',
        'createdAt',
        'updatedAt',
        'archivedAt',
        'submittedToAssisterAt',
        'submittedToLenderAt',
        'settledAt',
    ];

    public function setUp(): void
    {
        parent::setUp();

        $this->createApplicationData();
    }

    /**
     * @test
     *
     * @dataProvider listDataProvider
     */
    public function it_returns_data(string $route, string $component)
    {
        $this
            ->actingAs($this->resolveActor('admin'))
            ->get(route($route))
            ->assertOk()
            ->assertInertiaHasPagination($this->paginatedDataKey)
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component($component)
                ->has(sprintf('%s.data', $this->paginatedDataKey), 15)
                ->has(sprintf('%s.data.0', $this->paginatedDataKey), fn (AssertableInertia $data) => $data
                    ->hasAll($this->paginatedDataFields)
                    ->etc()
                )
            );
    }

    /**
     * @test
     *
     * @dataProvider listDataProvider
     */
    public function it_filters_by_name(string $route, string $component)
    {
        $this
            ->actingAs($this->resolveActor('admin'))
            ->get(route($route, [
                'filter' => 'noe',
            ]))
            ->assertOk()
            ->assertInertiaHasPagination($this->paginatedDataKey)
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component($component)
                ->has(sprintf('%s.data', $this->paginatedDataKey), 1)
            );
    }

    /**
     * @test
     *
     * @dataProvider listDataProvider
     */
    public function it_filters_by_user(string $route, string $component)
    {
        $this
            ->actingAs($this->resolveActor('admin'))
            ->get(route($route, [
                'user' => $this->resolveActor('admin')->id,
            ]))
            ->assertOk()
            ->assertInertiaHasPagination($this->paginatedDataKey)
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component($component)
                ->has(sprintf('%s.data', $this->paginatedDataKey), 1)
            );
    }

    /**
     * @test
     *
     * @dataProvider listDataProvider
     */
    public function it_filters_by_name_and_user(string $route, string $component)
    {
        $this
            ->actingAs($this->resolveActor('admin'))
            ->get(route($route, [
                'user' => $this->resolveActor('admin')->id,
                'filter' => 'gallagher',
            ]))
            ->assertOk()
            ->assertInertiaHasPagination($this->paginatedDataKey)
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component($component)
                ->has(sprintf('%s.data', $this->paginatedDataKey), 1)
            );
    }

    /**
     * @test
     *
     * @dataProvider listDataProvider
     */
    public function it_paginates_data(string $route, string $component)
    {
        $this
            ->actingAs($this->resolveActor('admin'))
            ->get(route($route, [
                'page' => 4,
                'per_page' => 6,
            ]))
            ->assertOk()
            ->assertInertiaHasPagination($this->paginatedDataKey)
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component($component)
                ->has(sprintf('%s.data', $this->paginatedDataKey), 5)
            );
    }

    /**
     * @test
     *
     * @dataProvider listDataProvider
     */
    public function it_returns_validation_errors_for_bad_requests(string $route, string $component)
    {
        $this
            ->actingAs($this->resolveActor('admin'))
            ->followingRedirects()
            ->get(route($route, [
                'sort' => 'uh oh',
            ]))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component($component)
                ->has(sprintf('%s.data', $this->paginatedDataKey), 15)
            )
            ->assertInertiaHasPagination($this->paginatedDataKey)
            ->assertInertiaHasErrors('sort', 'order');
    }

    /**
     * @test
     *
     * @dataProvider listDataProvider
     */
    public function it_doesnt_display_for_unauthorised_users(string $route, string $component)
    {
        $this
            ->actingAs($this->resolveActor('user'))
            ->followingRedirects()
            ->get(route($route, [
                'user' => $this->resolveActor('admin')->id,
            ]))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component($component)
                ->has(sprintf('%s.data', $this->paginatedDataKey), 1)
            )
            ->assertInertiaHasPagination($this->paginatedDataKey)
            ->assertInertiaHasErrors('user');
    }

    /**
     * @test
     *
     * @dataProvider listDataProvider
     */
    public function it_doesnt_display_for_unauthenticated_users(string $route, string $component)
    {
        $this
            ->get(route($route))
            ->assertRedirectToRoute('login');
    }

    /**
     * @test
     */
    public function it_redirects_to_people_page_on_consumer_application_from_base_route()
    {
        $application = Application::factory()->consumerJoint()->withOccupancies()->create();

        $this->actingAs($this->resolveActor('admin'))
            ->get(route('inertia.applications.show', [
                'application' => $application->guid,
            ]))
            ->assertRedirectToRoute('inertia.applications.people', [
                'application' => $application->guid,
            ]);
    }

    /**
     * @test
     */
    public function it_redirects_to_roles_page_on_commercial_application_from_base_route()
    {
        $application = Application::factory()->commercialIndividual()->withOccupancies()->create();

        $this->actingAs($this->resolveActor('admin'))
            ->get(route('inertia.applications.show', [
                'application' => $application->guid,
            ]))
            ->assertRedirectToRoute('inertia.applications.roles', [
                'application' => $application->guid,
            ]);
    }

    /** @test */
    public function it_redirects_with_embed_parameter()
    {
        $application = Application::factory()->commercialIndividual()->withOccupancies()->create();

        $this->actingAs($this->resolveActor('admin'))
            ->get(route('inertia.applications.show', [
                'application' => $application->guid,
                'embed' => 'mycrm',
            ]))
            ->assertRedirectToRoute('inertia.applications.roles', [
                'application' => $application->guid,
                'embed' => 'mycrm',
            ]);
    }

    /**
     * @test
     */
    public function it_returns_ok_response_for_people_page()
    {
        $application = Application::factory()->consumerJoint()->withOccupancies()->create();

        $this->actingAs($this->resolveActor('admin'))
            ->get(route('inertia.applications.people', [
                'application' => $application->guid,
            ]))
            ->assertOk();
    }

    /**
     * @test
     */
    public function it_returns_ok_and_renders_people_page_on_initial_load()
    {
        $application = Application::factory()->consumerJoint()->withOccupancies()->create();

        $this->actingAs($this->resolveActor('admin'))
            ->get(route('inertia.applications.people', [
                'application' => $application->guid,
            ]))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Applications/PeoplePage')
                ->has('people')
                ->has('application')
            );
    }

    /**
     * @test
     */
    public function it_returns_ok_and_renders_assets_page_on_initial_load()
    {
        $application = Application::factory()->consumerJoint()->withOccupancies()->create();

        $this->actingAs($this->resolveActor('admin'))
            ->get(route('inertia.applications.assets', [
                'application' => $application->guid,
            ]))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Applications/AssetsPage')
                ->has('people')
                ->has('application')
            );
    }

    /**
     * @test
     */
    public function it_returns_ok_and_renders_expenses_page_on_initial_load()
    {
        $application = Application::factory()->consumerJoint()->withExpenses()->create();

        $this->actingAs($this->resolveActor('admin'))
            ->get(route('inertia.applications.expenses', [
                'application' => $application->guid,
            ]))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Applications/ExpensesPage')
                ->has('application')
            );
    }

    /**
     * @test
     */
    public function it_returns_ok_and_renders_purchases_page_on_initial_load()
    {
        $application = Application::factory()->consumerJoint()->withOccupancies()->create();

        $this->actingAs($this->resolveActor('admin'))
            ->get(route('inertia.applications.purchases', [
                'application' => $application->guid,
            ]))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Applications/PurchasesPage')
                ->has('purchases')
                ->has('application')
            );
    }

    /** @test */
    public function it_returns_ok_and_renders_references_page_on_initial_load()
    {
        $application = Application::factory()->consumerJoint()->create();

        $this->actingAs($this->resolveActor('admin'))
            ->get(route('inertia.applications.references', [
                'application' => $application->guid,
            ]))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Applications/ReferencesPage')
                ->has('application')
                ->has('application.references'));
    }

    /** @test */
    public function it_returns_ok_and_renders_services_page_on_initial_load()
    {
        $application = Application::factory()->consumerJoint()->withExpenses()->create();

        $this->actingAs($this->resolveActor('admin'))
            ->get(route('inertia.applications.services', [
                'application' => $application->guid,
            ]))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Applications/ServicesPage')
                ->has('application')
                ->has('application.expenses')
                ->has('application.totalExpenses')
                ->has('people')
            );
    }

    /** @test */
    public function it_returns_ok_and_renders_loan_details_page_on_initial_load()
    {
        $application = Application::factory()->consumerJoint()->withLoan()->create();

        $this->actingAs($this->resolveActor('admin'))
            ->get(route('inertia.applications.loan-details', [
                'application' => $application->guid,
            ]))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Applications/LoanDetailsPage')
                ->has('application')
                ->has('application.loan')
            );
    }

    /**
     * @test
     */
    public function it_returns_application_on_initial_load()
    {
        $application = Application::factory()->consumerJoint()->withOccupancies()->create();

        $this->actingAs($this->resolveActor('admin'))
            ->get(route('inertia.applications.people', [
                'application' => $application->guid,
            ]))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Applications/PeoplePage')
                ->has('application')
            );
    }

    /**
     * @test
     */
    public function it_will_not_fail_without_occupancy_data()
    {
        $application = Application::factory()->consumerJoint()->create();

        $this->actingAs($this->resolveActor('admin'))
            ->get(route('inertia.applications.people', [
                'application' => $application->guid,
            ]))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Applications/PeoplePage')
                ->has('application')
            );
    }

    /**
     * @test
     */
    public function it_renders_application_edit_page(): void
    {
        $application = Application::factory()
            ->consumerIndividual()
            ->draft()
            ->create();

        $this->actingAs($this->resolveActor('admin'))
            ->get(route('inertia.applications.edit', $application->guid))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Applications/ApplicationPage')
                ->where('guid', $application->guid)
                ->has('nodifiCloudAccessToken')
            );
    }

    public function listDataProvider(): iterable
    {
        yield 'Drafts' => [
            'inertia.applications.drafts',
            'Applications/ListDraftsPage',
        ];

        yield 'Settled' => [
            'inertia.applications.settled',
            'Applications/ListSettledPage',
        ];

        yield 'Lost' => [
            'inertia.applications.lost',
            'Applications/ListLostPage',
        ];

        yield 'Archived' => [
            'inertia.applications.archived',
            'Applications/ListArchivedPage',
        ];
    }

    public function createApplicationData(): void
    {
        $lists = ['draft', 'submitted', 'settled', 'lost', 'archived'];
        foreach ($lists as $list) {
            // For testing pagination
            Application::factory()->$list()->withLoan()->owned()->count(20)->create();

            // For testing name filters.
            Application::factory()->$list()->withPeople()->withLoan()->owned()->create()
                ->people()
                ->first()
                ->update([
                    'first_name' => 'Noel',
                    'last_name' => 'Gallagher',
                ]);

            // For testing user filters.
            Application::factory()->$list()->withPeople()->withLoan()
                ->create([
                    'owner_user_id' => $this->resolveActor('admin')->id,
                ])
                ->people()
                ->first()
                ->update([
                    'first_name' => 'Liam',
                    'last_name' => 'Gallagher',
                ]);

            // For testing authorization.
            Application::factory()
                ->$list()
                ->withLoan()
                ->create([
                    'owner_user_id' => $this->resolveActor('user')->id,
                ]);
        }
    }
}
