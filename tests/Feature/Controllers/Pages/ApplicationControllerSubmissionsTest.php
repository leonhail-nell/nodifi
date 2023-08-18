<?php

declare(strict_types=1);

namespace Tests\Feature\Controllers\Pages;

use App\Models\Application\Application;
use Inertia\Testing\AssertableInertia;
use Tests\TenantedTestCase;

/**
 * @group Applications
 */
class ApplicationControllerSubmissionsTest extends TenantedTestCase
{
    private array $paginatedDataFields = [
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

    private string $route = 'inertia.applications.submissions';

    private string $renderedComponent = 'Applications/ListSubmissionsPage';

    public function setUp(): void
    {
        parent::setUp();

        $this->createApplicationData();
    }

    /**
     * @test
     *
     * @dataProvider submissionsDataProvider
     */
    public function it_returns_data(string $list)
    {
        $this
            ->actingAs($this->resolveActor('admin'))
            ->get(route($this->route))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component($this->renderedComponent)
                ->where(sprintf('total%sApplications', ucfirst($list)), 23)
                ->has(sprintf('%sApplications', $list), 10)
                ->has(sprintf('%sApplications.0', $list), fn (AssertableInertia $data) => $data
                    ->hasAll($this->paginatedDataFields)
                    ->where('status', ucfirst($list))
                    ->etc()
                )
            );
    }

    /**
     * @test
     *
     * @dataProvider submissionsDataProvider
     */
    public function it_filters_data_by_name(string $list)
    {
        $this
            ->actingAs($this->resolveActor('admin'))
            ->get(route($this->route, [
                'filter' => 'hayd',
            ]))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component($this->renderedComponent)
                ->where(sprintf('total%sApplications', ucfirst($list)), 1)
                ->has(sprintf('%sApplications', $list), 1)
                ->has(sprintf('%sApplications.0', $list), fn (AssertableInertia $data) => $data
                    ->hasAll($this->paginatedDataFields)
                    ->where('status', ucfirst($list))
                    ->where('name', sprintf('Haydn %s', ucfirst($list)))
                    ->etc()
                )
            );
    }

    /**
     * @test
     *
     * @dataProvider submissionsDataProvider
     */
    public function it_filters_data_by_user(string $list)
    {
        $this
            ->actingAs($this->resolveActor('admin'))
            ->get(route($this->route, [
                'user' => 1,
            ]))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component($this->renderedComponent)
                ->where(sprintf('total%sApplications', ucfirst($list)), 1)
                ->has(sprintf('%sApplications', $list), 1)
                ->has(sprintf('%sApplications.0', $list), fn (AssertableInertia $data) => $data
                    ->hasAll($this->paginatedDataFields)
                    ->where('status', ucfirst($list))
                    ->where('name', sprintf('Morgan %s', ucfirst($list)))
                    ->etc()
                )
            );
    }

    /**
     * @test
     *
     * @dataProvider submissionsDataProvider
     */
    public function it_filters_data_by_name_and_user(string $list)
    {
        $this
            ->actingAs($this->resolveActor('admin'))
            ->get(route($this->route, [
                'user' => 1,
                'filter' => 'Morgan',
            ]))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component($this->renderedComponent)
                ->where(sprintf('total%sApplications', ucfirst($list)), 1)
                ->has(sprintf('%sApplications', $list), 1)
                ->has(sprintf('%sApplications.0', $list), fn (AssertableInertia $data) => $data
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
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component($this->renderedComponent)
                ->where(sprintf('total%sApplications', ucfirst($list)), 0)
                ->has(sprintf('%sApplications', $list), 0)
            );
    }

    /**
     * @test
     *
     * @dataProvider submissionsDataProvider
     */
    public function it_returns_the_correct_amount_of_applications(string $list)
    {
        $this
            ->actingAs($this->resolveActor('admin'))
            ->get(route($this->route, [
                $list => 17,
            ]))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component($this->renderedComponent)
                ->where(sprintf('total%sApplications', ucfirst($list)), 23)
                ->has(sprintf('%sApplications', $list), 17)
                ->has(sprintf('%sApplications.0', $list), fn (AssertableInertia $data) => $data
                    ->hasAll($this->paginatedDataFields)
                    ->where('status', ucfirst($list))
                    ->etc()
                )
            );
    }

    /**
     * @test
     *
     * @dataProvider submissionsDataProvider
     */
    public function it_returns_validation_errors_on_bad_request(string $list)
    {
        $this
            ->actingAs($this->resolveActor('admin'))
            ->followingRedirects()
            ->get(route($this->route, [
                'user' => -1,
            ]))
            ->assertOk()
            ->assertInertiaHasErrors('user')
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component($this->renderedComponent)
                ->where(sprintf('total%sApplications', ucfirst($list)), 23)
                ->has(sprintf('%sApplications', $list), 10)
                ->has(sprintf('%sApplications.0', $list), fn (AssertableInertia $data) => $data
                    ->hasAll($this->paginatedDataFields)
                    ->where('status', ucfirst($list))
                    ->etc()
                )
            );
    }

    /**
     * @test
     *
     * @dataProvider submissionsDataProvider
     */
    public function it_only_shows_authororised_applications(string $list)
    {
        $this
            ->actingAs($this->resolveActor('user'))
            ->get(route($this->route))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component($this->renderedComponent)
                ->where(sprintf('total%sApplications', ucfirst($list)), 1)
                ->has(sprintf('%sApplications', $list), 1)
                ->has(sprintf('%sApplications.0', $list), fn (AssertableInertia $data) => $data
                    ->hasAll($this->paginatedDataFields)
                    ->where('status', ucfirst($list))
                    ->etc()
                )
            );
    }

    /**
     * @test
     *
     * @dataProvider submissionsDataProvider
     */
    public function it_has_validation_error_when_filtering_by_unaccessable_user(string $list)
    {
        $this
            ->actingAs($this->resolveActor('user'))
            ->followingRedirects()
            ->get(route($this->route, [
                'user' => $this->resolveActor('admin')->id,
            ]))
            ->assertOk()
            ->assertInertiaHasErrors('user')
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component($this->renderedComponent)
                ->where(sprintf('total%sApplications', ucfirst($list)), 1)
                ->has(sprintf('%sApplications', $list), 1)
                ->has(sprintf('%sApplications.0', $list), fn (AssertableInertia $data) => $data
                    ->hasAll($this->paginatedDataFields)
                    ->where('status', ucfirst($list))
                    ->etc()
                )
            );
    }

    /**
     * @test
     */
    public function it_redirects_if_unathenticated()
    {
        $this
            ->get(route($this->route))
            ->assertRedirectToRoute('login');
    }

    public function submissionsDataProvider(): iterable
    {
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
    }

    public function createApplicationData(): void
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
                    'owner_user_id' => $this->resolveActor('admin')->id,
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
                    'owner_user_id' => $this->resolveActor('user')->id,
                ]);
        }
    }
}
