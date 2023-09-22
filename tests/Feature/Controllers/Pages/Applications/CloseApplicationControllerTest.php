<?php

declare(strict_types=1);

namespace Tests\Feature\Controllers\Pages\Applications;

use App\Models\Application\Application;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use Tests\TenantedTestCase;

/**
 * @group Applications
 */
class CloseApplicationControllerTest extends TenantedTestCase
{
    /**
     * @test
     */
    public function it_closes_a_won_application(): void
    {
        $application = Application::factory()
            ->submitted()
            ->targetAssister()
            ->withOwner()
            ->withAssisterSubmissions()
            ->create();

        $this
            ->actingAs($this->resolveActor('admin'))
            ->from(route('inertia.applications.drafts'))
            ->post(route('inertia.applications.close', [
                'application' => $application->guid,
            ]), [
                'stage' => ApplicationStage::won()->value,
            ])
            ->assertRedirectToRoute('inertia.applications.drafts');

        $this->assertEquals(ApplicationStage::won(), $application->refresh()->stage);
    }

    /**
     * @test
     */
    public function it_closes_a_lost_application(): void
    {
        $application = Application::factory()
            ->submitted()
            ->targetAssister()
            ->withOwner()
            ->withAssisterSubmissions()
            ->create();

        $this
            ->actingAs($this->resolveActor('admin'))
            ->from(route('inertia.applications.drafts'))
            ->post(route('inertia.applications.close', [
                'application' => $application->guid,
            ]), [
                'stage' => ApplicationStage::lost()->value,
            ])
            ->assertRedirectToRoute('inertia.applications.drafts');

        $this->assertEquals(ApplicationStage::lost(), $application->refresh()->stage);
    }

    /**
     * @test
     */
    public function it_doesnt_close_an_application_when_unauthorized(): void
    {
        $application = Application::factory()
            ->submitted()
            ->targetAssister()
            ->withOwner()
            ->withAssisterSubmissions()
            ->create();

        $this
            ->actingAs($this->resolveActor('user'))
            ->post(route('inertia.applications.close', [
                'application' => $application->guid,
            ]), [
                'stage' => ApplicationStage::lost()->value,
            ])
            ->assertForbidden();

        $this->assertEquals(ApplicationStatus::submitted(), $application->refresh()->status);
    }

    /**
     * @test
     */
    public function it_doesnt_close_an_application_with_bad_request_no_stage(): void
    {
        $application = Application::factory()
            ->submitted()
            ->targetAssister()
            ->withOwner()
            ->withAssisterSubmissions()
            ->create();

        $this
            ->actingAs($this->resolveActor('user'))
            ->from(route('inertia.applications.drafts'))
            ->followingRedirects()
            ->post(route('inertia.applications.close', [
                'application' => $application->guid,
            ]))
            ->assertInertiaHasErrors('stage');

        $this->assertEquals(ApplicationStatus::submitted(), $application->refresh()->status);
    }

    /**
     * @test
     */
    public function it_doesnt_close_an_application_with_bad_request_invalid_stage(): void
    {
        $application = Application::factory()
            ->submitted()
            ->targetAssister()
            ->withOwner()
            ->withAssisterSubmissions()
            ->create();

        $this
            ->actingAs($this->resolveActor('user'))
            ->from(route('inertia.applications.drafts'))
            ->followingRedirects()
            ->post(route('inertia.applications.close', [
                'application' => $application->guid,
                'stage' => ApplicationStage::wrapUp(),
            ]))
            ->assertInertiaHasErrors('stage');

        $this->assertEquals($application->refresh()->status, ApplicationStatus::submitted());
    }
}
