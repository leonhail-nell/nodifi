<?php

namespace Tests\Feature;

use App\Models\Application\Application;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\User;
use Illuminate\Support\Facades\Date;
use Illuminate\Testing\TestResponse;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\TenantedTestCase;

/**
 * @group Dashboard
 * @group Dashboard-Metrics
 */
class DashboardControllerTest extends TenantedTestCase
{
    use AuthenticatesApiUsers;
    use MatchesSnapshots;

    /** @test */
    public function it_can_request_in_new_endpoint(): void
    {
        $this
            ->getJson(
                route('dashboard', [
                    'data' => [
                        'unit' => 'days',
                        'interval' => 5,
                    ],
                ]),
                $this->authenticateAs($this->resolveActor('admin'))
            )
            ->assertOk();
    }

    /** @test */
    public function it_returns_dashboard_metrics_correctly(): void
    {
        /** @var \App\User */
        $user = User::factory()->registered()->active()->create([
            'username' => 'testing.transfer.registered',
            'preferred_name' => 'Testy Test',
        ]);
        Application::factory()->review()->create(['owner_user_id' => $user->id]);

        $this->assertMatchesObjectSnapshot(
            $this
                ->getJson(
                    route('dashboard', [
                        'data' => [
                            'unit' => 'days',
                            'interval' => 5,
                        ],
                    ]),
                    $this->authenticateAs($this->resolveActor('transfer.registered'))
                )
                ->assertOk()
                ->json('data')
        );
    }

    /** @test */
    public function it_fallsback_to_defaults_when_no_applications_exist(): void
    {
        $this
            ->getJson(route('dashboard'), $this->authenticateAs(User::firstWhere('username', 'testing.admin')))
            ->assertOk()
            ->tap(function (TestResponse $r) {
                $this->assertSame('0', $r->json('data.metrics.applications.label'));
                $this->assertSame('0', $r->json('data.metrics.settlements.label'));
                $this->assertSame('0%', $r->json('data.metrics.conversions.label'));

                $this->assertSame('0', $r->json('data.pipeline.review.label'));
                $this->assertSame('0', $r->json('data.pipeline.submitted.label'));
                $this->assertSame('0', $r->json('data.pipeline.approved.label'));
                $this->assertSame('0', $r->json('data.pipeline.committed.label'));
            });
    }

    /** @test */
    public function it_accepts_unit_and_interval_via_route(): void
    {
        $this
            ->getJson(route('dashboard', [
                'data' => [
                    'interval' => 7,
                    'unit' => 'days',
                ],
            ]), $this->authenticateAs(User::firstWhere('username', 'testing.admin')))
            ->assertOk()
            ->tap(function (TestResponse $r) {
                collect($r->json('data.metrics'))
                    ->merge(collect($r->json('data.pipeline')))
                    ->pluck('interval')->each(function (array $interval) {
                        $this->assertSame(7, $interval['value']);
                        $this->assertSame('Days', $interval['unit']);
                    });
            });
    }

    /** @test */
    public function it_handles_preferred_name_in_greeting(): void
    {
        User::factory()->registered()->active()->create([
            'username' => 'testing.transfer.registered',
            'preferred_name' => 'Drake',
            'first_name' => 'Aubrey',
        ]);

        $this
            ->getJson(
                route('dashboard', [
                    'data' => [
                        'unit' => 'days',
                        'interval' => 5,
                    ],
                ]),
                $this->authenticateAs($this->resolveActor('transfer.registered'))
            )
            ->assertOk()
            ->tap(fn (TestResponse $r) => $this->assertSame('Welcome Drake!', $r->json('data.greeting')));
    }

    /** @test */
    public function it_falls_back_to_first_name_in_greeting(): void
    {
        User::factory()->registered()->active()->create([
            'username' => 'testing.transfer.registered',
            'preferred_name' => null,
            'first_name' => 'Aubrey',
        ]);

        $this
            ->getJson(
                route('dashboard', [
                    'data' => [
                        'unit' => 'days',
                        'interval' => 5,
                    ],
                ]),
                $this->authenticateAs($this->resolveActor('transfer.registered'))
            )
            ->assertOk()
            ->tap(fn (TestResponse $r) => $this->assertSame('Welcome Aubrey!', $r->json('data.greeting')));
    }

    /** @test */
    public function it_does_not_return_applications_that_are_out_of_filter_bounds(): void
    {
        $user = User::firstWhere('username', 'testing.user');

        $user->ownedApplications()->saveMany([
            Application::factory()->make([
                'created_at' => Date::now()->subDays(31),
            ]),
            Application::factory()->make([
                'created_at' => Date::now(),
            ]),
        ]);

        // There is behaviour that assumes applications are *always* created as DRAFT, in this instance we need to override it.
        $user->ownedApplications->map(fn (Application $a) => $a->update(['status' => ApplicationStatus::submitted()]));

        $this
            ->getJson(route('dashboard', [
                'data' => [
                    'unit' => 'days',
                    'interval' => 30,
                ],
            ]), $this->authenticateAs($user))
            ->assertOk()
            ->tap(function (TestResponse $response) {
                $this->assertEquals(1, $response->json('data.metrics.applications.label'));
            });
    }

    /** @test */
    public function it_returns_applications_within_filter_bounds(): void
    {
        $user = User::firstWhere('username', 'testing.user');

        $user->ownedApplications()->saveMany([
            Application::factory()->make([
                'created_at' => Date::now()->subDays(31),
            ]),
            Application::factory()->make([
                'created_at' => Date::now(),
            ]),
        ]);

        // There is behaviour that assumes applications are *always* created as DRAFT, in this instance we need to override it.
        $user->ownedApplications->map(fn (Application $a) => $a->update(['status' => ApplicationStatus::submitted()]));

        $this
            ->getJson(route('dashboard', [
                'data' => [
                    'unit' => 'days',
                    'interval' => 60,
                ],
            ]), $this->authenticateAs($user))
            ->assertOk()
            ->tap(function (TestResponse $response) {
                $this->assertEquals(2, $response->json('data.metrics.applications.label'));
            });
    }

    /**
     * @test
     */
    public function it_returns_settled_applications_based_on_settlement_date(): void
    {
        $user = User::firstWhere('username', 'testing.user');

        $user->ownedApplications()->saveMany([
            Application::factory()->settled()->make()->forceCreate([
                'created_at' => Date::now(),
                'settlement_date' => Date::now()->subDays(31),
            ]),
            Application::factory()->settled()->make()->forceCreate([
                'created_at' => Date::now(),
                'settlement_date' => Date::now(),
            ]),
            Application::factory()->settled()->make()->forceCreate([
                'created_at' => Date::now(),
                'settlement_date' => Date::now()->subYear(),
            ]),
        ]);

        // There is behaviour that assumes applications are *always* created as DRAFT, in this instance we need to override it.
        $user->ownedApplications->map(fn (Application $a) => $a->update(['status' => ApplicationStatus::closedWon()]));

        $this
            ->getJson(route('dashboard', [
                'data' => [
                    'unit' => 'days',
                    'interval' => 60,
                ],
            ]), $this->authenticateAs($user))
            ->assertOk()
            ->tap(function (TestResponse $response) {
                $this->assertEquals(2, $response->json('data.metrics.settlements.label'));
            });
    }

    /**
     * @test
     */
    public function it_ignores_drafts_in_application_count(): void
    {
        $user = User::firstWhere('username', 'testing.user');

        $user->ownedApplications()->saveMany([
            Application::factory()->settled()->make([
                'created_at' => Date::now(),
            ]),
            Application::factory()->make([
                'created_at' => Date::now(),
            ]),
        ]);

        // There is behaviour that assumes applications are *always* created as DRAFT, in this instance we need to override it.
        $user->ownedApplications->first()->update(['status' => ApplicationStatus::approved()]);

        $this
            ->getJson(route('dashboard', [
                'data' => [
                    'unit' => 'days',
                    'interval' => 60,
                ],
            ]), $this->authenticateAs($user))
            ->assertOk()
            ->tap(function (TestResponse $response) {
                $this->assertEquals(1, $response->json('data.metrics.applications.label'));
            });
    }
}
