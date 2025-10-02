<?php

declare(strict_types=1);

use App\Models\Application\Application;
use Inertia\Testing\AssertableInertia;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Tools');

beforeEach(function () {
    createApplicationSubmissionData($this);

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

    $this->route = 'inertia.applications.submissions';

    $this->renderedComponent = 'Applications/ListSubmissionsPage';
});

it('returns data', function (string $list) {
    $this
        ->actingAs($this->resolveActor('admin'))
        ->get(route($this->route))
        ->assertOk()
        ->assertInertia(
            fn (AssertableInertia $page) => $page
                ->component($this->renderedComponent)
                ->where(sprintf('total%sApplications', ucfirst($list)), 23)
                ->has(sprintf('%sApplications', $list), 10)
                ->has(
                    sprintf('%sApplications.0', $list),
                    fn (AssertableInertia $data) => $data
                        ->hasAll($this->paginatedDataFields)
                        ->where('status', ucfirst($list))
                        ->etc()
                )
        );
})->with('submissionsDataProvider');

it('filters data by name', function (string $list) {
    $this
        ->actingAs($this->resolveActor('admin'))
        ->get(route($this->route, [
            'filter' => 'hayd',
        ]))
        ->assertOk()
        ->assertInertia(
            fn (AssertableInertia $page) => $page
                ->component($this->renderedComponent)
                ->where(sprintf('total%sApplications', ucfirst($list)), 1)
                ->has(sprintf('%sApplications', $list), 1)
                ->has(
                    sprintf('%sApplications.0', $list),
                    fn (AssertableInertia $data) => $data
                        ->hasAll($this->paginatedDataFields)
                        ->where('status', ucfirst($list))
                        ->where('name', sprintf('Haydn %s', ucfirst($list)))
                        ->etc()
                )
        );
})->with('submissionsDataProvider');

it('filters data by user', function (string $list) {
    $this
        ->actingAs($this->resolveActor('admin'))
        ->get(route($this->route, [
            'user' => 1,
        ]))
        ->assertOk()
        ->assertInertia(
            fn (AssertableInertia $page) => $page
                ->component($this->renderedComponent)
                ->where(sprintf('total%sApplications', ucfirst($list)), 1)
                ->has(sprintf('%sApplications', $list), 1)
                ->has(
                    sprintf('%sApplications.0', $list),
                    fn (AssertableInertia $data) => $data
                        ->hasAll($this->paginatedDataFields)
                        ->where('status', ucfirst($list))
                        ->where('name', sprintf('Morgan %s', ucfirst($list)))
                        ->etc()
                )
        );
})->with('submissionsDataProvider');

it('filters data by name and user', function (string $list) {
    $this
        ->actingAs($this->resolveActor('admin'))
        ->get(route($this->route, [
            'user' => 1,
            'filter' => 'Morgan',
        ]))
        ->assertOk()
        ->assertInertia(
            fn (AssertableInertia $page) => $page
                ->component($this->renderedComponent)
                ->where(sprintf('total%sApplications', ucfirst($list)), 1)
                ->has(sprintf('%sApplications', $list), 1)
                ->has(
                    sprintf('%sApplications.0', $list),
                    fn (AssertableInertia $data) => $data
                        ->hasAll($this->paginatedDataFields)
                        ->where('status', ucfirst($list))
                        ->where('name', sprintf('Morgan %s', ucfirst($list)))
                        ->etc()
                )
        );

    $this
        ->actingAs($this->resolveActor('admin'))
        ->get(route($this->route, [
            'user' => 1,
            'filter' => 'Haydn',
        ]))
        ->assertOk()
        ->assertInertia(
            fn (AssertableInertia $page) => $page
                ->component($this->renderedComponent)
                ->where(sprintf('total%sApplications', ucfirst($list)), 0)
                ->has(sprintf('%sApplications', $list), 0)
        );
})->with('submissionsDataProvider');

it('returns the correct amount of applications', function (string $list) {
    $this
        ->actingAs($this->resolveActor('admin'))
        ->get(route($this->route, [
            $list => 17,
        ]))
        ->assertOk()
        ->assertInertia(
            fn (AssertableInertia $page) => $page
                ->component($this->renderedComponent)
                ->where(sprintf('total%sApplications', ucfirst($list)), 23)
                ->has(sprintf('%sApplications', $list), 17)
                ->has(
                    sprintf('%sApplications.0', $list),
                    fn (AssertableInertia $data) => $data
                        ->hasAll($this->paginatedDataFields)
                        ->where('status', ucfirst($list))
                        ->etc()
                )
        );
})->with('submissionsDataProvider');

it('returns validation errors on bad request', function (string $list) {
    $this
        ->actingAs($this->resolveActor('admin'))
        ->followingRedirects()
        ->get(route($this->route, [
            'user' => -1,
        ]))
        ->assertOk()
        ->assertInertiaHasErrors('user')
        ->assertInertia(
            fn (AssertableInertia $page) => $page
                ->component($this->renderedComponent)
                ->where(sprintf('total%sApplications', ucfirst($list)), 23)
                ->has(sprintf('%sApplications', $list), 10)
                ->has(
                    sprintf('%sApplications.0', $list),
                    fn (AssertableInertia $data) => $data
                        ->hasAll($this->paginatedDataFields)
                        ->where('status', ucfirst($list))
                        ->etc()
                )
        );
})->with('submissionsDataProvider');

it('only shows authororised applications', function (string $list) {
    $this
        ->actingAs($this->resolveActor('user'))
        ->get(route($this->route))
        ->assertOk()
        ->assertInertia(
            fn (AssertableInertia $page) => $page
                ->component($this->renderedComponent)
                ->where(sprintf('total%sApplications', ucfirst($list)), 1)
                ->has(sprintf('%sApplications', $list), 1)
                ->has(
                    sprintf('%sApplications.0', $list),
                    fn (AssertableInertia $data) => $data
                        ->hasAll($this->paginatedDataFields)
                        ->where('status', ucfirst($list))
                        ->etc()
                )
        );
})->with('submissionsDataProvider');

it('has validation error when filtering by unaccessable user', function (string $list) {
    $this
        ->actingAs($this->resolveActor('user'))
        ->followingRedirects()
        ->get(route($this->route, [
            'user' => $this->resolveActor('admin')->id,
        ]))
        ->assertOk()
        ->assertInertiaHasErrors('user')
        ->assertInertia(
            fn (AssertableInertia $page) => $page
                ->component($this->renderedComponent)
                ->where(sprintf('total%sApplications', ucfirst($list)), 1)
                ->has(sprintf('%sApplications', $list), 1)
                ->has(
                    sprintf('%sApplications.0', $list),
                    fn (AssertableInertia $data) => $data
                        ->hasAll($this->paginatedDataFields)
                        ->where('status', ucfirst($list))
                        ->etc()
                )
        );
})->with('submissionsDataProvider');

it('redirects if unathenticated', function () {
    $this
        ->get(route($this->route))
        ->assertRedirectToRoute('login');
});

dataset('submissionsDataProvider', function () {
    yield 'Review' => [
        'review',
    ];

    yield 'Submitted' => [
        'submitted',
    ];

    yield 'Approved' => [
        'approved',
    ];

    yield 'Committed' => [
        'committed',
    ];
});

function createApplicationSubmissionData(TenantedTestCase $test): void
{
    // A bunch of apps that should never show up in the submissions page.
    Application::factory()->draft()->withLoan()->owned()->count(20)->create();
    Application::factory()->settled()->withLoan()->owned()->count(20)->create();
    Application::factory()->lost()->withLoan()->owned()->count(20)->create();
    Application::factory()->archived()->withLoan()->owned()->count(20)->create();

    // ...And a bunch that should.
    Application::factory()->review()->withLoan()->owned()->count(20)->create();
    Application::factory()->submitted()->withLoan()->owned()->count(20)->create();
    Application::factory()->approved()->withLoan()->owned()->count(20)->create();
    Application::factory()->committed()->withLoan()->owned()->count(20)->create();

    // ... And some we can filter.
    $lists = ['review', 'submitted', 'approved', 'committed'];

    foreach ($lists as $list) {
        // For testing name filters.
        Application::factory()->$list()->consumerIndividual()->owned()
            ->create()
            ->people()
            ->first()
            ->update([
                'first_name' => 'Haydn',
                'last_name' => ucfirst($list),
            ]);

        // For testing user filters.
        Application::factory()->$list()->consumerIndividual()
            ->create([
                'owner_user_id' => $test->resolveActor('admin')->id,
            ])
            ->people()
            ->first()
            ->update([
                'first_name' => 'Morgan',
                'last_name' => ucfirst($list),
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
