<?php

declare(strict_types=1);

namespace Tests\Feature\Actions\Applications;

use App\Actions\Applications\GetTotalSubmissions;
use App\Http\Requests\Pages\ListApplicationsRequest;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\User;
use Illuminate\Foundation\Testing\Concerns\InteractsWithTime;
use Illuminate\Http\Request;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Tests\TenantedTestCase;

class GetTotalSubmissionsTestRequest extends ListApplicationsRequest {}

#[Group('Applications')]
#[Group('ApplicationFiltering')]
class GetTotalSubmissionsTest extends TenantedTestCase
{
    use InteractsWithTime;

    private GetTotalSubmissions $action;

    private ListApplicationsRequest $request;

    protected function setUp(): void
    {
        parent::setUp();

        $this->action = $this->app->get(GetTotalSubmissions::class);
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

    #[DataProvider('applicationStatusDataProvider')]
    #[Test]
    public function it_filters_out_unowned_applications(string $status): void
    {
        Application::factory()->owned()->withLoan()->$status()->count(20)->create();
        Application::factory()->withLoan()->$status()->create();

        $total = $this
            ->configureRequest([], $this->resolveActor('admin'))
            ->action
            ->__invoke($this->request, ApplicationStatus::from($status), 10);

        $this->assertEquals(20, $total);
    }

    #[DataProvider('applicationStatusDataProvider')]
    #[Test]
    public function it_filters_out_unaccessible_applications(string $status): void
    {
        Application::factory()->withLoan()->$status()->create([
            'owner_user_id' => $this->resolveActor('admin'),
        ]);
        Application::factory()->withLoan()->$status()->count(20)->create([
            'owner_user_id' => $this->resolveActor('user'),
        ]);

        $total = $this
            ->configureRequest([], $this->resolveActor('user'))
            ->action
            ->__invoke($this->request, ApplicationStatus::from($status), 10);

        $this->assertEquals(20, $total);
    }

    #[DataProvider('applicationStatusDataProvider')]
    #[Test]
    public function it_filters_out_applications_with_other_statuses(string $status): void
    {
        Application::factory()->owned()->withLoan()->$status()->count(20)->create();
        Application::factory()->owned()->withLoan()->review()->create();
        Application::factory()->owned()->withLoan()->submitted()->create();
        Application::factory()->owned()->withLoan()->approved()->create();
        Application::factory()->owned()->withLoan()->committed()->create();
        Application::factory()->owned()->withLoan()->draft()->create();
        Application::factory()->owned()->withLoan()->settled()->create();
        Application::factory()->owned()->withLoan()->lost()->create();
        Application::factory()->owned()->withLoan()->archived()->create();

        $total = $this
            ->configureRequest([], $this->resolveActor('admin'))
            ->action
            ->__invoke($this->request, ApplicationStatus::from($status), 10);

        $this->assertEquals(21, $total);
    }

    #[DataProvider('applicationStatusDataProvider')]
    #[Test]
    public function it_filters_by_first_name(string $status): void
    {
        Application::factory()->owned()->withLoan()->whereIsBarney()->$status()->count(20)->create();
        Application::factory()->owned()->withLoan()->$status()->create()
            ->people()
            ->save(Person::factory()->create([
                'first_name' => 'Julia',
                'last_name' => 'Roberts',
            ]));

        $total = $this
            ->configureRequest([
                'filter' => 'barney',
            ], $this->resolveActor('admin'))
            ->action
            ->__invoke($this->request, ApplicationStatus::from($status), 10);

        $this->assertEquals(20, $total);
    }

    #[DataProvider('applicationStatusDataProvider')]
    #[Test]
    public function it_filters_by_last_name(string $status): void
    {
        Application::factory()->owned()->withLoan()->whereIsBarney()->$status()->count(20)->create();
        Application::factory()->owned()->withLoan()->$status()->create()
            ->people()
            ->save(Person::factory()->create([
                'first_name' => 'Julia',
                'last_name' => 'Roberts',
            ]));

        $total = $this
            ->configureRequest([
                'filter' => 'rubble',
            ], $this->resolveActor('admin'))
            ->action
            ->__invoke($this->request, ApplicationStatus::from($status), 10);

        $this->assertEquals(20, $total);
    }

    #[DataProvider('applicationStatusDataProvider')]
    #[Test]
    public function it_filters_by_people_full_name(string $status): void
    {
        Application::factory()->owned()->withLoan()->whereIsBarney()->$status()->count(20)->create();
        Application::factory()->owned()->withLoan()->$status()->create()
            ->people()
            ->save(Person::factory()->create([
                'first_name' => 'Julia',
                'last_name' => 'Roberts',
            ]));

        $total = $this
            ->configureRequest([
                'filter' => 'barney rubble',
            ], $this->resolveActor('admin'))
            ->action
            ->__invoke($this->request, ApplicationStatus::from($status), 10);

        $this->assertEquals(20, $total);
    }

    #[DataProvider('applicationStatusDataProvider')]
    #[Test]
    public function it_filters_by_owner(string $status): void
    {
        Application::factory()->withLoan()->$status()->create([
            'owner_user_id' => $this->resolveActor('admin'),
        ]);
        Application::factory()->withLoan()->$status()->count(20)->create([
            'owner_user_id' => $this->resolveActor('user'),
        ]);

        $total = $this
            ->configureRequest([
                'user' => $this->resolveActor('user')->id,
            ], $this->resolveActor('admin'))
            ->action
            ->__invoke($this->request, ApplicationStatus::from($status), 10);

        $this->assertEquals(20, $total);
    }

    private function configureRequest(array $data, User $user): self
    {
        $this->app->bind('request', fn () => Request::create('/', 'GET', $data)->setUserResolver(fn () => $user));

        $this->request = $this->app->get(GetTotalSubmissionsTestRequest::class);

        return $this;
    }
}
