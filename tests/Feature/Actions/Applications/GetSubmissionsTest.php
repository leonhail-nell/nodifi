<?php

declare(strict_types=1);

namespace Tests\Feature\Actions\Applications;

use App\Actions\Applications\GetSubmissions;
use App\Http\Requests\Pages\ListApplicationsRequest;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Lead;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\User;
use Illuminate\Foundation\Testing\Concerns\InteractsWithTime;
use Illuminate\Http\Request;
use Tests\Concerns\MocksSnowflakes;
use Tests\TenantedTestCase;

class GetSubmissionsTestRequest extends ListApplicationsRequest
{
}

/**
 * @group Applications
 */
class GetSubmissionsTest extends TenantedTestCase
{
    use InteractsWithTime;
    use MocksSnowflakes;

    private GetSubmissions $action;

    private ListApplicationsRequest $request;

    public function setUp(): void
    {
        parent::setUp();

        $this->action = $this->app->get(GetSubmissions::class);
    }

    /**
     * @test
     *
     * @dataProvider applicationStatusDataProvider
     */
    public function it_filters_out_unowned_applications(string $status)
    {
        Application::factory()->owned()->withLoan()->$status()->create();
        Application::factory()->withLoan()->$status()->create();

        $applications = $this
            ->configureRequest([], $this->resolveActor('admin'))
            ->action
            ->__invoke($this->request, ApplicationStatus::from($status), 10);

        $this->assertEquals(1, $applications->count());
    }

    /**
     * @test
     *
     * @dataProvider applicationStatusDataProvider
     */
    public function it_filters_out_unaccessible_applications(string $status)
    {
        Application::factory()->withLoan()->$status()->create([
            'owner_user_id' => $this->resolveActor('admin'),
        ]);
        Application::factory()->withLoan()->$status()->create([
            'owner_user_id' => $this->resolveActor('user'),
        ]);

        $applications = $this
            ->configureRequest([], $this->resolveActor('user'))
            ->action
            ->__invoke($this->request, ApplicationStatus::from($status), 10);

        $this->assertEquals(1, $applications->count());
    }

    /**
     * @test
     *
     * @dataProvider applicationStatusDataProvider
     */
    public function it_filters_out_applications_with_other_statuses(string $status)
    {
        Application::factory()->owned()->withLoan()->$status()->create();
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
            ->__invoke($this->request, ApplicationStatus::from($status), 10);

        $this->assertEquals(2, $applications->count());
    }

    /**
     * @test
     *
     * @dataProvider applicationStatusDataProvider
     */
    public function it_filters_by_lead_name(string $status)
    {
        Application::factory()->owned()->withLoan()->$status()->create()
            ->leads()
            ->save(Lead::factory()->create([
                'name' => 'A Very Filterable Name',
            ]));
        Application::factory()->owned()->withLoan()->$status()->create()
            ->leads()
            ->save(Lead::factory()->create([
                'name' => 'A Not-very Filterable Name',
            ]));

        $applications = $this
            ->configureRequest([
                'filter' => 'a very',
            ], $this->resolveActor('admin'))
            ->action
            ->__invoke($this->request, ApplicationStatus::from($status), 10);

        $this->assertEquals(1, $applications->count());
    }

    /**
     * @test
     *
     * @dataProvider applicationStatusDataProvider
     */
    public function it_filters_by_business_name(string $status)
    {
        Application::factory()->owned()->withLoan()->$status()->create()
            ->businesses()
            ->save(Business::factory()->create([
                'registered_business_name' => 'Cash Me Outside',
            ]));
        Application::factory()->owned()->withLoan()->$status()->create()
            ->businesses()
            ->save(Business::factory()->create([
                'registered_business_name' => 'How Bout Dat?',
            ]));

        $applications = $this
            ->configureRequest([
                'filter' => 'me o',
            ], $this->resolveActor('admin'))
            ->action
            ->__invoke($this->request, ApplicationStatus::from($status), 10);

        $this->assertEquals(1, $applications->count());
    }

    /**
     * @test
     *
     * @dataProvider applicationStatusDataProvider
     */
    public function it_filters_by_people_first_name(string $status)
    {
        Application::factory()->owned()->withLoan()->$status()->create()
            ->people()
            ->save(Person::factory()->create([
                'first_name' => 'Hugh',
                'last_name' => 'Grant',
            ]));
        Application::factory()->owned()->withLoan()->$status()->create()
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
            ->__invoke($this->request, ApplicationStatus::from($status), 10);

        $this->assertEquals(1, $applications->count());
    }

    /**
     * @test
     *
     * @dataProvider applicationStatusDataProvider
     */
    public function it_filters_by_people_last_name(string $status)
    {
        Application::factory()->owned()->withLoan()->$status()->create()
            ->people()
            ->save(Person::factory()->create([
                'first_name' => 'Hugh',
                'last_name' => 'Grant',
            ]));
        Application::factory()->owned()->withLoan()->$status()->create()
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
            ->__invoke($this->request, ApplicationStatus::from($status), 10);

        $this->assertEquals(1, $applications->count());
    }

    /**
     * @test
     *
     * @dataProvider applicationStatusDataProvider
     */
    public function it_filters_by_people_full_name(string $status)
    {
        Application::factory()->owned()->withLoan()->$status()->create()
            ->people()
            ->save(Person::factory()->create([
                'first_name' => 'Hugh',
                'last_name' => 'Grant',
            ]));
        Application::factory()->owned()->withLoan()->$status()->create()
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
            ->__invoke($this->request, ApplicationStatus::from($status), 10);

        $this->assertEquals(1, $applications->count());
    }

    /**
     * @test
     *
     * @dataProvider applicationStatusDataProvider
     */
    public function it_filters_by_owner(string $status)
    {
        Application::factory()->withLoan()->$status()->create([
            'owner_user_id' => $this->resolveActor('admin'),
        ]);
        $app = Application::factory()->withLoan()->$status()->create([
            'owner_user_id' => $this->resolveActor('user'),
        ]);

        $applications = $this
            ->configureRequest([
                'user' => $this->resolveActor('user')->id,
            ], $this->resolveActor('admin'))
            ->action
            ->__invoke($this->request, ApplicationStatus::from($status), 10);

        $this->assertEquals(1, $applications->count());
        $this->assertEquals($app->id, $applications->all()[0]->id);
    }

    /**
     * @test
     *
     * @dataProvider applicationStatusDataProvider
     */
    public function it_sorts_by_default(string $status)
    {
        $this->travelTo('2020-01-01 00:00:00');
        Application::factory()->owned()->withLoan()->$status()->create();
        $this->travel(1)->day();
        $app = Application::factory()->owned()->withLoan()->$status()->create();

        $applications = $this
            ->configureRequest([], $this->resolveActor('admin'))
            ->action
            ->__invoke($this->request, ApplicationStatus::from($status), 10);

        $this->assertEquals(2, $applications->count());
        $this->assertEquals($app->id, $applications->first()->id);
    }

    /**
     * @test
     *
     * @dataProvider applicationStatusDataProvider
     */
    public function it_returns_the_correct_amount_of_data(string $status)
    {
        $user = User::factory()->active()->create();

        Application::factory()->owned($user)->withLoan()->$status()->count(50)->create();

        $applications = $this
            ->configureRequest([], $this->resolveActor('admin'))
            ->action
            ->__invoke($this->request, ApplicationStatus::from($status), 10);

        $this->assertEquals(10, $applications->count());

        $applications = $this
            ->configureRequest([], $this->resolveActor('admin'))
            ->action
            ->__invoke($this->request, ApplicationStatus::from($status), 20);

        $this->assertEquals(20, $applications->count());
    }

    public static function applicationStatusDataProvider(): iterable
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

    private function configureRequest(array $data, User $user): self
    {
        $this->app->bind('request', fn () => Request::create('/', 'GET', $data)->setUserResolver(fn () => $user));

        $this->request = $this->app->get(GetSubmissionsTestRequest::class);

        return $this;
    }
}
