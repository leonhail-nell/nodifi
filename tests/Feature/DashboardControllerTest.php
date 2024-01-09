<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Application\Application;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\User;
use Illuminate\Support\Facades\Date;
use Illuminate\Testing\TestResponse;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    AuthenticatesApiUsers::class,
)->group('Dashboard', 'Dashboard-Metrics');

it('can request in new endpoint', function () {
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
});

it('returns dashboard metrics correctly', function () {
    /** @var \App\User */
    $user = User::factory()->registered()->active()->create([
        'username' => 'testing.transfer.registered',
        'preferred_name' => 'Testy Test',
    ]);
    Application::factory()->review()->create(['owner_user_id' => $user->id]);

    expect(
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
    )->toMatchSnapshot();
});

it('fallsback to defaults when no applications exist', function () {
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
});

it('accepts unit and interval via route', function () {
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
});

it('handles preferred name in greeting', function () {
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
});

it('falls back to first name in greeting', function () {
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
});

it('does not return applications that are out of filter bounds', function () {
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
});

it('returns applications within filter bounds', function () {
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
});

it('returns settled applications based on settlement date', function () {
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
});

it('ignores drafts in application count', function () {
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
});
