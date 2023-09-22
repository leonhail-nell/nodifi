<?php

declare(strict_types=1);

namespace Tests\Feature\Controllers\Pages\Applications;

use App\Enums\NotificationType;
use App\Models\Application\Application;
use Illuminate\Support\Facades\Event;
use Inertia\Testing\AssertableInertia;
use Tests\TenantedTestCase;

/**
 * @group Applications
 */
class WithdrawApplicationControllerTest extends TenantedTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Event::fake();
    }

    /**
     * @test
     */
    public function it_displays_the_withdraw_page(): void
    {
        $application = Application::factory()
            ->submitted()
            ->targetAssister()
            ->withOwner()
            ->withAssisterSubmissions()
            ->create();

        $this
            ->actingAs($this->resolveActor('admin'))
            ->get(route('inertia.applications.withdraw.show', [
                'application' => $application->guid,
            ]))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Applications/WithdrawPage')
                ->has('application')
            );
    }

    /**
     * @test
     */
    public function it_doesnt_display_the_withdraw_page_when_unauthorized(): void
    {
        $application = Application::factory()
            ->submitted()
            ->targetAssister()
            ->withOwner()
            ->withAssisterSubmissions()
            ->create();

        $this
            ->actingAs($this->resolveActor('user'))
            ->get(route('inertia.applications.withdraw.show', [
                'application' => $application->guid,
            ]))
            ->assertForbidden();
    }

    /**
     * @test
     */
    public function it_withdraws_an_application(): void
    {
        $application = Application::factory()
            ->submitted()
            ->targetAssister()
            ->withOwner()
            ->withActiveAssisterSubmissions()
            ->create();

        $this
            ->actingAs($this->resolveActor('admin'))
            ->from(route('inertia.applications.withdraw.show', [
                'application' => $application->guid,
            ]))
            ->followingRedirects()
            ->post(route('inertia.applications.withdraw', [
                'application' => $application->guid,
            ]), [
                'message' => 'i wanna withdraw',
            ])
            ->assertOk()
            ->assertInertiaHasNotification(NotificationType::Success)
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Applications/ListSubmissionsPage')
            );

        $this->assertCount(1, $application->fileNotes);
    }

    /**
     * @test
     */
    public function it_doesnt_withdraw_an_application_when_unauthorized(): void
    {
        $application = Application::factory()
            ->submitted()
            ->targetAssister()
            ->withOwner()
            ->withActiveAssisterSubmissions()
            ->create();

        $this
            ->actingAs($this->resolveActor('user'))
            ->post(route('inertia.applications.withdraw', [
                'application' => $application->guid,
            ]), [
                'message' => 'i wanna withdraw',
            ])
            ->assertForbidden();

        $this->assertCount(0, $application->fileNotes);
    }

    /**
     * @test
     */
    public function it_fails_when_invalid_data_is_sent(): void
    {
        $application = Application::factory()
            ->submitted()
            ->targetAssister()
            ->withOwner()
            ->withActiveAssisterSubmissions()
            ->create();

        $this
            ->actingAs($this->resolveActor('admin'))
            ->from(route('inertia.applications.withdraw.show', [
                'application' => $application->guid,
            ]))
            ->followingRedirects()
            ->post(route('inertia.applications.withdraw', [
                'application' => $application->guid,
            ]))
            ->assertInertiaHasErrors('message');

        $this->assertCount(0, $application->fileNotes);
    }
}
