<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\User;
use Inertia\Testing\AssertableInertia;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Tools');

beforeEach(function () {
    createApplicationData($this);

    $this->paginatedDataKey = 'applications';

    $this->paginatedDataFields = [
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
});

it('returns data', function (string $route, string $component) {
    $this
        ->actingAs($this->resolveActor('admin'))
        ->get(route($route))
        ->assertOk()
        ->assertInertiaHasPagination($this->paginatedDataKey)
        ->assertInertia(
            fn (AssertableInertia $page) => $page
                ->component($component)
                ->has(sprintf('%s.data', $this->paginatedDataKey), 15)
                ->has(
                    sprintf('%s.data.0', $this->paginatedDataKey),
                    fn (AssertableInertia $data) => $data
                        ->hasAll($this->paginatedDataFields)
                        ->etc()
                )
        );
})->with('listDataProvider');

it('filters by name', function (string $route, string $component) {
    $this
        ->actingAs($this->resolveActor('admin'))
        ->get(route($route, [
            'filter' => 'noe',
        ]))
        ->assertOk()
        ->assertInertiaHasPagination($this->paginatedDataKey)
        ->assertInertia(
            fn (AssertableInertia $page) => $page
                ->component($component)
                ->has(sprintf('%s.data', $this->paginatedDataKey), 1)
        );
})->with('listDataProvider');

it('filters by user', function (string $route, string $component) {
    $this
        ->actingAs($this->resolveActor('admin'))
        ->get(route($route, [
            'user' => $this->resolveActor('admin')->id,
        ]))
        ->assertOk()
        ->assertInertiaHasPagination($this->paginatedDataKey)
        ->assertInertia(
            fn (AssertableInertia $page) => $page
                ->component($component)
                ->has(sprintf('%s.data', $this->paginatedDataKey), 1)
        );
})->with('listDataProvider');

it('filters by name and user', function (string $route, string $component) {
    $this
        ->actingAs($this->resolveActor('admin'))
        ->get(route($route, [
            'user' => $this->resolveActor('admin')->id,
            'filter' => 'gallagher',
        ]))
        ->assertOk()
        ->assertInertiaHasPagination($this->paginatedDataKey)
        ->assertInertia(
            fn (AssertableInertia $page) => $page
                ->component($component)
                ->has(sprintf('%s.data', $this->paginatedDataKey), 1)
        );
})->with('listDataProvider');

it('paginates data', function (string $route, string $component) {
    $this
        ->actingAs($this->resolveActor('admin'))
        ->get(route($route, [
            'page' => 4,
            'per_page' => 6,
        ]))
        ->assertOk()
        ->assertInertiaHasPagination($this->paginatedDataKey)
        ->assertInertia(
            fn (AssertableInertia $page) => $page
                ->component($component)
                ->has(sprintf('%s.data', $this->paginatedDataKey), 5)
        );
})->with('listDataProvider');

it('returns validation errors for bad requests', function (string $route, string $component) {
    $this
        ->actingAs($this->resolveActor('admin'))
        ->followingRedirects()
        ->get(route($route, [
            'sort' => 'uh oh',
        ]))
        ->assertOk()
        ->assertInertia(
            fn (AssertableInertia $page) => $page
                ->component($component)
                ->has(sprintf('%s.data', $this->paginatedDataKey), 15)
        )
        ->assertInertiaHasPagination($this->paginatedDataKey)
        ->assertInertiaHasErrors('sort', 'order');
})->with('listDataProvider');

it('returns validation error for per page', function () {
    $this
        ->actingAs($this->resolveActor('admin'))
        ->followingRedirects()
        ->get(route('inertia.applications.drafts', [
            'per_page' => 'uh oh',
        ]))
        ->assertOk()
        ->assertInertiaHasPagination($this->paginatedDataKey)
        ->assertInertiaHasErrors('per_page');
});

it('returns users with no name', function () {
    User::factory()->active()->create([
        'username' => null,
        'first_name' => null,
        'last_name' => null,
    ]);

    $this
        ->actingAs($this->resolveActor('admin'))
        ->followingRedirects()
        ->get(route('inertia.applications.drafts'))
        ->assertOk();
});

it('doesnt display for unauthorised users', function (string $route, string $component) {
    $this
        ->actingAs($this->resolveActor('user'))
        ->followingRedirects()
        ->get(route($route, [
            'user' => $this->resolveActor('admin')->id,
        ]))
        ->assertOk()
        ->assertInertia(
            fn (AssertableInertia $page) => $page
                ->component($component)
                ->has(sprintf('%s.data', $this->paginatedDataKey), 1)
        )
        ->assertInertiaHasPagination($this->paginatedDataKey)
        ->assertInertiaHasErrors('user');
})->with('listDataProvider');

it('doesnt display for unauthenticated users', function (string $route, string $component) {
    $this
        ->get(route($route))
        ->assertRedirectToRoute('login');
})->with('listDataProvider');

it('redirects to loan details page from base route', function () {
    $application = Application::factory()->consumerJoint()->withOccupancies()->create();

    $this->actingAs($this->resolveActor('admin'))
        ->get(route('inertia.applications.show', [
            'application' => $application->guid,
        ]))
        ->assertRedirectToRoute('inertia.applications.loan-details', [
            'application' => $application->guid,
        ]);
});

it('redirects with embed parameter', function () {
    $application = Application::factory()->commercialIndividual()->withOccupancies()->create();

    $this->actingAs($this->resolveActor('admin'))
        ->get(route('inertia.applications.show', [
            'application' => $application->guid,
            'embed' => 'mycrm',
        ]))
        ->assertRedirectToRoute('inertia.applications.loan-details', [
            'application' => $application->guid,
            'embed' => 'mycrm',
        ]);
});

it('returns ok response for people page', function () {
    $application = Application::factory()->consumerJoint()->withOccupancies()->create();

    $this->actingAs($this->resolveActor('admin'))
        ->get(route('inertia.applications.people', [
            'application' => $application->guid,
        ]))
        ->assertOk();
});

it('returns ok and renders people page on initial load', function () {
    $application = Application::factory()->consumerJoint()->withOccupancies()->create();

    $this->actingAs($this->resolveActor('admin'))
        ->get(route('inertia.applications.people', [
            'application' => $application->guid,
        ]))
        ->assertOk()
        ->assertInertia(
            fn (AssertableInertia $page) => $page
                ->component('Applications/PeoplePage')
                ->has('people')
                ->has('application')
        );
});

it('returns ok and renders assets page on initial load', function () {
    $application = Application::factory()->consumerJoint()->withOccupancies()->create();

    $this->actingAs($this->resolveActor('admin'))
        ->get(route('inertia.applications.assets', [
            'application' => $application->guid,
        ]))
        ->assertOk()
        ->assertInertia(
            fn (AssertableInertia $page) => $page
                ->component('Applications/AssetsPage')
                ->has('people')
                ->has('application')
                ->has('application.people')
        );
});

it('returns ok and renders expenses page on initial load', function () {
    $application = Application::factory()->consumerJoint()->withExpenses()->create();

    $this->actingAs($this->resolveActor('admin'))
        ->get(route('inertia.applications.expenses', [
            'application' => $application->guid,
        ]))
        ->assertOk()
        ->assertInertia(
            fn (AssertableInertia $page) => $page
                ->component('Applications/ExpensesPage')
                ->has('application')
                ->has('application.people')
        );
});

it('returns ok and renders purchases page on initial load', function () {
    $application = Application::factory()->consumerJoint()->withOccupancies()->create();

    $this->actingAs($this->resolveActor('admin'))
        ->get(route('inertia.applications.purchases', [
            'application' => $application->guid,
        ]))
        ->assertOk()
        ->assertInertia(
            fn (AssertableInertia $page) => $page
                ->component('Applications/PurchasesPage')
                ->has('purchases')
                ->has('application')
                ->has('application.people')
        );
});

it('returns ok and renders references page on initial load', function () {
    $application = Application::factory()->consumerJoint()->create();

    $this->actingAs($this->resolveActor('admin'))
        ->get(route('inertia.applications.references', [
            'application' => $application->guid,
        ]))
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('Applications/ReferencesPage')
            ->has('application')
            ->has('application.people')
            ->has('application.references'));
});

it('returns ok and renders services page on initial load', function () {
    $application = Application::factory()->consumerJoint()->withExpenses()->create();

    $this->actingAs($this->resolveActor('admin'))
        ->get(route('inertia.applications.services', [
            'application' => $application->guid,
        ]))
        ->assertOk()
        ->assertInertia(
            fn (AssertableInertia $page) => $page
                ->component('Applications/ServicesPage')
                ->has('application')
                ->has('application.expenses')
                ->has('application.people')
                ->has('application.totalExpenses')
                ->has('people')
        );
});

it('returns ok and renders loan details page on initial load', function () {
    $application = Application::factory()->consumerJoint()->withLoan()->create();

    $this->actingAs($this->resolveActor('admin'))
        ->get(route('inertia.applications.loan-details', [
            'application' => $application->guid,
        ]))
        ->assertOk()
        ->assertInertia(
            fn (AssertableInertia $page) => $page
                ->component('Applications/LoanDetailsPage')
                ->has('application')
                ->has('application.loan')
                ->has('application.people')
        );
});

it('returns application on initial load', function () {
    $application = Application::factory()->consumerJoint()->withOccupancies()->create();

    $this->actingAs($this->resolveActor('admin'))
        ->get(route('inertia.applications.people', [
            'application' => $application->guid,
        ]))
        ->assertOk()
        ->assertInertia(
            fn (AssertableInertia $page) => $page
                ->component('Applications/PeoplePage')
                ->has('application')
        );
});

it('will not fail without occupancy data', function () {
    $application = Application::factory()->consumerJoint()->create();

    $this->actingAs($this->resolveActor('admin'))
        ->get(route('inertia.applications.people', [
            'application' => $application->guid,
        ]))
        ->assertOk()
        ->assertInertia(
            fn (AssertableInertia $page) => $page
                ->component('Applications/PeoplePage')
                ->has('application')
        );
});

it('renders application edit page', function () {
    $application = Application::factory()
        ->consumerIndividual()
        ->draft()
        ->create();

    $this->actingAs($this->resolveActor('admin'))
        ->get(route('inertia.applications.edit', $application->guid))
        ->assertOk()
        ->assertInertia(
            fn (AssertableInertia $page) => $page
                ->component('Applications/ApplicationPage')
                ->where('guid', $application->guid)
                ->has('nodifiCloudAccessToken')
        );
});

it('renders application lender submisson  flow', function () {
    $application = Application::factory()
        ->consumerIndividual()
        ->draft()
        ->create();

    $this->actingAs($this->resolveActor('admin'))
        ->get(route('inertia.applications.lender', [
            'application' => $application->guid,
        ]))
        ->assertOk()
        ->assertInertia(
            fn (AssertableInertia $page) => $page
                ->component('Applications/ApplicationPage')
                ->where('guid', $application->guid)
                ->has('nodifiCloudAccessToken')
                ->has('lender')
        );
});

dataset('listDataProvider', function () {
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
});

function createApplicationData(TenantedTestCase $test): void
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
                'owner_user_id' => $test->resolveActor('admin')->id,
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
                'owner_user_id' => $test->resolveActor('user')->id,
            ]);
    }
}
