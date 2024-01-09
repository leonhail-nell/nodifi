<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\User;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Support\Carbon;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\Concerns\HasPayloads;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    AuthenticatesApiUsers::class,
    HasPayloads::class,
)->group('Inertia');

it('can request endpoint', function (): void {
    $this
        ->actingAs($this->resolveActor('admin'))
        ->get(route('inertia.home'))
        ->assertOk();
});

it('returns dashboard greeting correctly', function (): void {
    $this
        ->actingAs(User::factory()->registered()->active()->create([
            'username' => 'testing.user.basil',
            'first_name' => 'Basil',
        ]))
        ->get(route('inertia.home'))
        ->assertInertia(fn (Assert $page) => $page->where('dashboard.greeting', 'Welcome Basil!'));

});

it('returns application metrics correctly', function (): void {
    /** @var \App\User */
    $user = User::factory()->registered()->active()->create([
        'username' => 'testing.transfer.registered',
    ]);

    $s = new Sequence(
        [
            'status' => ApplicationStatus::review()->value,
        ],
        [
            'status' => ApplicationStatus::closedWon()->value,
            'settlement_date' => new Carbon('now'),
        ],
    );

    Application::factory()
        ->count(2)
        ->create(['owner_user_id' => $user->id])
        ->each(function (Application $application) use ($s) {
            $application->update($s());
        });

    $this
        ->actingAs($user)
        ->get(route('inertia.home'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('dashboard.metrics.applications.label', '2')
            ->where('dashboard.metrics.settlements.label', '1')
            ->where('dashboard.metrics.conversions.label', '50%')
        );
});

it('returns pipeline metrics correctly', function (): void {
    /** @var \App\User */
    $user = User::factory()->registered()->active()->create([
        'username' => 'testing.transfer.registered',
    ]);

    $s = new Sequence(
        ['status' => ApplicationStatus::review()->value],
        ['status' => ApplicationStatus::approved()->value],
        ['status' => ApplicationStatus::submitted()->value],
        ['status' => ApplicationStatus::committed()->value],
    );

    Application::factory()
        ->count(4)
        ->create(['owner_user_id' => $user->id])
        ->each(function (Application $application) use ($s) {
            $application->update($s());
        });

    $this
        ->actingAs($user)
        ->get(route('inertia.home'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('dashboard.pipeline.review.label', '1')
            ->where('dashboard.pipeline.submitted.label', '1')
            ->where('dashboard.pipeline.committed.label', '1')
            ->where('dashboard.pipeline.approved.label', '1')
        );
});

it('fallsback to defaults when no applications exist', function (): void {
    $this
        ->actingAs($this->resolveActor('admin'))
        ->get(route('inertia.home'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('dashboard.metrics.applications.label', '0')
            ->where('dashboard.metrics.settlements.label', '0')
            ->where('dashboard.metrics.conversions.label', '0%')
            ->where('dashboard.pipeline.review.label', '0')
            ->where('dashboard.pipeline.submitted.label', '0')
            ->where('dashboard.pipeline.approved.label', '0')
            ->where('dashboard.pipeline.committed.label', '0')
        );
});

it('accepts unit and interval via route', function (): void {
    $this
        ->actingAs($this->resolveActor('admin'))
        ->get(route('inertia.home', [
            'unit' => 'days',
            'interval' => 7,
        ]))
        ->assertInertia(fn (Assert $page) => $page
            ->where('dashboard.metrics.applications.interval.value', 7)
            ->where('dashboard.metrics.applications.interval.unit', 'Days')
            ->where('dashboard.metrics.applications.interval.label', '7 days')
        );
});

it('handles preferred name in greeting', function (): void {
    $this
        ->actingAs(User::factory()->registered()->active()->create([
            'username' => 'testing.transfer.registered',
            'preferred_name' => 'Drake',
            'first_name' => 'Aubrey',
        ]))
        ->get(route('inertia.home'))
        ->assertInertia(fn (Assert $page) => $page->where('dashboard.greeting', 'Welcome Drake!'));
});

it('handles invalid request', function () {
    $this
        ->actingAs($this->resolveActor('admin'))
        ->get(route('inertia.home', [
            'unit' => 2,
            'interval' => 'z',
        ]))
        ->assertRedirect()
        ->assertSessionHasErrors();
});
