<?php

declare(strict_types=1);

namespace Tests\Feature\Actions\Applications;

use App\Actions\Applications\ListApplications;
use App\Enums\Applications\ApplicationList;
use App\Http\Requests\Pages\ListApplicationsRequest;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Lead;
use App\Models\Application\Person;
use App\User;
use Database\Seeders\Tests\Applications\CommercialLendingSeeder;
use Illuminate\Foundation\Testing\Concerns\InteractsWithTime;
use Illuminate\Http\Request;
use Tests\Concerns\MocksSnowflakes;
use Tests\TenantedTestCase;

class ListApplicationsTestRequest extends ListApplicationsRequest
{
}

/**
 * @group Applications
 */
class ListApplicationsTest extends TenantedTestCase
{
    use InteractsWithTime;
    use MocksSnowflakes;

    private ListApplications $action;

    private ListApplicationsRequest $request;

    public function setUp(): void
    {
        parent::setUp();

        $this->action = $this->app->get(ListApplications::class);
    }

    /**
     * @test
     *
     * @dataProvider applicationListDataProvider
     */
    public function it_filters_out_unowned_applications(string $list, string $state)
    {
        Application::factory()->owned()->withLoan()->$state()->create();
        Application::factory()->withLoan()->$state()->create();

        $applications = $this
            ->configureRequest([], $this->resolveActor('admin'))
            ->action
            ->__invoke($this->request, ApplicationList::from($list));

        $this->assertEquals(1, $applications->count());
    }

    /**
     * @test
     *
     * @dataProvider applicationListDataProvider
     */
    public function it_filters_out_unaccessible_applications(string $list, string $state)
    {
        Application::factory()->withLoan()->$state()->create([
            'owner_user_id' => $this->resolveActor('admin'),
        ]);
        Application::factory()->withLoan()->$state()->create([
            'owner_user_id' => $this->resolveActor('user'),
        ]);

        $applications = $this
            ->configureRequest([], $this->resolveActor('user'))
            ->action
            ->__invoke($this->request, ApplicationList::from($list));

        $this->assertEquals(1, $applications->count());
    }

    /**
     * @test
     *
     * @dataProvider applicationListDataProvider
     */
    public function it_filters_out_applications_in_other_lists(string $list, string $state)
    {
        Application::factory()->owned()->withLoan()->$state()->create();
        Application::factory()->owned()->withLoan()->review()->create();
        Application::factory()->owned()->withLoan()->submitted()->create();
        Application::factory()->owned()->withLoan()->approved()->create();
        Application::factory()->owned()->withLoan()->committed()->create();
        Application::factory()->owned()->withLoan()->draft()->create();
        Application::factory()->owned()->withLoan()->settled()->create();
        Application::factory()->owned()->withLoan()->lost()->create();
        Application::factory()->owned()->withLoan()->archived()->create();

        $applications = $this
            ->configureRequest([], $this->resolveActor('admin'))
            ->action
            ->__invoke($this->request, ApplicationList::from($list));

        $this->assertEquals(2, $applications->count());
    }

    /**
     * @test
     *
     * @dataProvider applicationListDataProvider
     */
    public function it_filters_out_commercial_applications_by_default(string $list, string $state)
    {
        $this->seed(CommercialLendingSeeder::class);
        $commercialApp = Application::first();
        $commercialApp->owner_user_id = $this->resolveActor('user')->id;
        $commercialApp->save();

        Application::factory()->withLoan()->{$state}()->create([
            'owner_user_id' => $this->resolveActor('user'),
        ]);

        $applications = $this
            ->configureRequest([], $this->resolveActor('user'))
            ->action
            ->__invoke($this->request, ApplicationList::from($list));

        $this->assertEquals(1, $applications->count());
    }

    /**
     * @test
     *
     * @dataProvider applicationListDataProvider
     */
    public function it_filters_by_lead_name(string $list, string $state)
    {
        Application::factory()->owned()->withLoan()->$state()->create()
            ->leads()
            ->save(Lead::factory()->create([
                'name' => 'A Very Filterable Name',
            ]));
        Application::factory()->owned()->withLoan()->$state()->create()
            ->leads()
            ->save(Lead::factory()->create([
                'name' => 'A Not-very Filterable Name',
            ]));

        $applications = $this
            ->configureRequest([
                'filter' => 'a very',
            ], $this->resolveActor('admin'))
            ->action
            ->__invoke($this->request, ApplicationList::from($list));

        $this->assertEquals(1, $applications->count());
    }

    /**
     * @test
     *
     * @dataProvider applicationListDataProvider
     */
    public function it_filters_by_business_name(string $list, string $state)
    {
        Application::factory()->owned()->withLoan()->$state()->create()
            ->businesses()
            ->save(Business::factory()->create([
                'registered_business_name' => 'Cash Me Outside',
            ]));
        Application::factory()->owned()->withLoan()->$state()->create()
            ->businesses()
            ->save(Business::factory()->create([
                'registered_business_name' => 'How Bout Dat?',
            ]));

        $applications = $this
            ->configureRequest([
                'filter' => 'me o',
            ], $this->resolveActor('admin'))
            ->action
            ->__invoke($this->request, ApplicationList::from($list));

        $this->assertEquals(1, $applications->count());
    }

    /**
     * @test
     *
     * @dataProvider applicationListDataProvider
     */
    public function it_filters_by_people_first_name(string $list, string $state)
    {
        Application::factory()->owned()->withLoan()->$state()->create()
            ->people()
            ->save(Person::factory()->create([
                'first_name' => 'Hugh',
                'last_name' => 'Grant',
            ]));
        Application::factory()->owned()->withLoan()->$state()->create()
            ->people()
            ->save(Person::factory()->create([
                'first_name' => 'Julia',
                'last_name' => 'Roberts',
            ]));

        $applications = $this
            ->configureRequest([
                'filter' => 'hugH',
            ], $this->resolveActor('admin'))
            ->action
            ->__invoke($this->request, ApplicationList::from($list));

        $this->assertEquals(1, $applications->count());
    }

    /**
     * @test
     *
     * @dataProvider applicationListDataProvider
     */
    public function it_filters_by_people_last_name(string $list, string $state)
    {
        Application::factory()->owned()->withLoan()->$state()->create()
            ->people()
            ->save(Person::factory()->create([
                'first_name' => 'Hugh',
                'last_name' => 'Grant',
            ]));
        Application::factory()->owned()->withLoan()->$state()->create()
            ->people()
            ->save(Person::factory()->create([
                'first_name' => 'Julia',
                'last_name' => 'Roberts',
            ]));

        $applications = $this
            ->configureRequest([
                'filter' => 'ROB',
            ], $this->resolveActor('admin'))
            ->action
            ->__invoke($this->request, ApplicationList::from($list));

        $this->assertEquals(1, $applications->count());
    }

    /**
     * @test
     *
     * @dataProvider applicationListDataProvider
     */
    public function it_filters_by_people_full_name(string $list, string $state)
    {
        Application::factory()->owned()->withLoan()->$state()->create()
            ->people()
            ->save(Person::factory()->create([
                'first_name' => 'Hugh',
                'last_name' => 'Grant',
            ]));
        Application::factory()->owned()->withLoan()->$state()->create()
            ->people()
            ->save(Person::factory()->create([
                'first_name' => 'Julia',
                'last_name' => 'Roberts',
            ]));

        $applications = $this
            ->configureRequest([
                'filter' => 'julia roberts',
            ], $this->resolveActor('admin'))
            ->action
            ->__invoke($this->request, ApplicationList::from($list));

        $this->assertEquals(1, $applications->count());
    }

    /**
     * @test
     *
     * @dataProvider applicationListDataProvider
     */
    public function it_filters_by_owner(string $list, string $state)
    {
        Application::factory()->withLoan()->$state()->create([
            'owner_user_id' => $this->resolveActor('admin'),
        ]);
        $app = Application::factory()->withLoan()->$state()->create([
            'owner_user_id' => $this->resolveActor('user'),
        ]);

        $applications = $this
            ->configureRequest([
                'user' => $this->resolveActor('user')->id,
            ], $this->resolveActor('admin'))
            ->action
            ->__invoke($this->request, ApplicationList::from($list));

        $this->assertEquals(1, $applications->count());
        $this->assertEquals($app->id, $applications->all()[0]->id);
    }

    /**
     * @test
     *
     * @dataProvider applicationListDataProvider
     */
    public function it_filters_by_applications_type(string $list, string $state)
    {
        if ($state === 'draft') {
            $state = 'drafts';
        }

        $this->seed(CommercialLendingSeeder::class);
        $commercialApp = Application::first();
        $commercialApp->owner_user_id = $this->resolveActor('user')->id;
        $commercialApp->save();

        Application::factory()->withLoan()->{$state}()->create([
            'owner_user_id' => $this->resolveActor('user'),
        ]);

        $applications = $this
            ->configureRequest([
                'type' => $state,
            ], $this->resolveActor('admin'))
            ->action
            ->__invoke($this->request);

        $this->assertEquals(1, $applications->count());
    }

    /**
     * @test
     */
    public function it_filters_by_applications_type_with_data_set_commercial_lending(): void
    {
        $this->seed(CommercialLendingSeeder::class);
        $commercialApp = Application::first();
        $commercialApp->owner_user_id = $this->resolveActor('user')->id;
        $commercialApp->save();

        $applications = $this
            ->configureRequest([
                'type' => ApplicationList::CommercialLending->value,
            ], $this->resolveActor('admin'))
            ->action
            ->__invoke($this->request);

        $this->assertEquals(1, $applications->count());
    }

    /**
     * @test
     *
     * @dataProvider applicationListDataProvider
     */
    public function it_sorts_by_default(string $list, string $state)
    {
        $this->travelTo('2020-01-01 00:00:00');
        $app1 = Application::factory()->owned()->withLoan()->$state()->create();
        $this->travel(1)->day();
        $app2 = Application::factory()->owned()->withLoan()->$state()->create();

        $applications = $this
            ->configureRequest([], $this->resolveActor('admin'))
            ->action
            ->__invoke($this->request, ApplicationList::from($list));

        $this->assertEquals(2, $applications->count());
        $this->assertEquals($app2->id, $applications->all()[0]->id);

        $applications = $this
            ->configureRequest([
                'sort' => 'created_at',
                'order' => 1,
            ], $this->resolveActor('admin'))
            ->action
            ->__invoke($this->request, ApplicationList::from($list));

        $this->assertEquals(2, $applications->count());
        $this->assertEquals($app1->id, $applications->all()[0]->id);
    }

    /**
     * @test
     *
     * @dataProvider applicationListDataProvider
     */
    public function it_paginates_the_data(string $list, string $state)
    {
        Application::factory()->owned()->withLoan()->$state()->count(14)->create();

        $applications = $this
            ->configureRequest([
                'page' => 2,
                'per_page' => 12,
            ], $this->resolveActor('admin'))
            ->action
            ->__invoke($this->request, ApplicationList::from($list));

        $this->assertEquals(2, $applications->count());
        $this->assertEquals(12, $applications->items()->perPage());
        $this->assertEquals(2, $applications->toArray()['meta']['last_page']);
    }

    public static function applicationListDataProvider(): iterable
    {
        yield 'Drafts' => [
            'drafts',
            'draft',
        ];

        yield 'Settled' => [
            'settled',
            'settled',
        ];

        yield 'Lost' => [
            'lost',
            'lost',
        ];

        yield 'Archived' => [
            'archived',
            'archived',
        ];
    }

    private function configureRequest(array $data, User $user): self
    {
        $this->app->bind('request', fn () => Request::create('/', 'GET', $data)->setUserResolver(fn () => $user));

        $this->request = $this->app->get(ListApplicationsTestRequest::class);

        return $this;
    }
}
