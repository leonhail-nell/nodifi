<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Application\Application;
use App\Nodifi\Enum\Values\ApplicationStatus;

use Spatie\Snapshots\MatchesSnapshots;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\Concerns\HasPayloads;
use Tests\TenantedTestCase;
use App\User;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Support\Carbon;

/**
 * @group Homepage
 */
class HomePageControllerTest extends TenantedTestCase
{
    use AuthenticatesApiUsers;
    use HasPayloads;
    use MatchesSnapshots;

    private $action;

    /** @test */
    public function it_can_request_endpoint(): void
    {
        $this
            ->actingAs($this->resolveActor('admin'))
            ->get(route('inertia.home'))->assertOk();
    }

    /** @test */
    public function it_returns_dashboard_greeting_correctly(): void
    {
        /** @var \App\User */
        User::factory()->registered()->active()->create([
            'username' => 'testing.user.basil',
            'first_name' => 'Basil',
        ]);

        $this
            ->actingAs($this->resolveActor('user.basil'))
            ->get(route('inertia.home'))->assertInertia(fn (Assert $page) => $page
                ->where('dashboard.greeting', 'Welcome Basil!'));

    }

    /** @test */
    public function it_returns_application_metrics_correctly(): void
    {
        /** @var \App\User */
        $user = User::factory()->registered()->active()->create([
            'username' => 'testing.transfer.registered',
        ]);

        $s = new Sequence(
            ['status' => ApplicationStatus::review()->value],
            [
                'status' => ApplicationStatus::closedWon()->value,
                'settlement_date' => new Carbon('now')
            ],
        );

        Application::factory()
            ->count(2)
            ->create(['owner_user_id' => $user->id])
            ->each(function (Application $application) use ($s) {
                $application->update($s());
            });

        $this
            ->actingAs($this->resolveActor('transfer.registered'))
            ->get(route('inertia.home'))->assertInertia(fn (Assert $page) => $page
                ->where('dashboard.metrics.applications.label', '2')
                ->where('dashboard.metrics.settlements.label', '1')
                ->where('dashboard.metrics.conversions.label', '50%')
            );
    }

    /** @test */
    public function it_returns_pipeline_metrics_correctly(): void
    {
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
            ->actingAs($this->resolveActor('transfer.registered'))
            ->get(route('inertia.home'))->assertInertia(fn (Assert $page) => $page
                ->where('dashboard.pipeline.review.label', '1')
                ->where('dashboard.pipeline.submitted.label', '1')
                ->where('dashboard.pipeline.committed.label', '1')
                ->where('dashboard.pipeline.approved.label', '1')
            );
    }

    /** @test */
    public function it_fallsback_to_defaults_when_no_applications_exist(): void
    {
        $this
            ->actingAs($this->resolveActor('admin'))
            ->get(route('inertia.home'))->assertInertia(fn (Assert $page) => $page
                ->where('dashboard.metrics.applications.label', '0')
                ->where('dashboard.metrics.settlements.label', '0')
                ->where('dashboard.metrics.conversions.label', '0%')
                ->where('dashboard.pipeline.review.label', '0')
                ->where('dashboard.pipeline.submitted.label', '0')
                ->where('dashboard.pipeline.approved.label', '0')
                ->where('dashboard.pipeline.committed.label', '0')
            );
    }

    /** @test */
    public function it_accepts_unit_and_interval_via_route(): void
    {
        $this
        ->actingAs($this->resolveActor('admin'))
        ->get(route('inertia.home', [
            'unit' => 'days',
            'interval' => 7,
        ]))->assertInertia(fn (Assert $page) => $page
            ->where('dashboard.metrics.applications.interval.value' , 7)
            ->where('dashboard.metrics.applications.interval.unit' , 'Days')
            ->where('dashboard.metrics.applications.interval.label' , '7 days')
        );
    }

    /** @test */
    public function it_handles_preferred_name_in_greeting(): void
    {
        /** @var \App\User */
        User::factory()->registered()->active()->create([
            'username' => 'testing.transfer.registered',
            'preferred_name' => 'Drake',
            'first_name' => 'Aubrey',
        ]);

        $this
            ->actingAs($this->resolveActor('transfer.registered'))
            ->get(route('inertia.home'))->assertInertia(fn (Assert $page) => $page
                ->where('dashboard.greeting', 'Welcome Drake!'));
    }

    /** @test */
    public function it_handles_invalid_request()
    {
        $this
            ->actingAs($this->resolveActor('admin'))
            ->get(route('inertia.home', [
                'unit' => 2,
                'interval' => 'z',
            ]))
            ->assertRedirect()
            ->assertSessionHasErrors();
    }
}
