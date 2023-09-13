<?php

declare(strict_types=1);

namespace Tests\Feature\Controllers\Pages\Applications;

use App\Enums\NotificationType;
use App\Models\Application\Application;
use Inertia\Testing\AssertableInertia;
use Tests\TenantedTestCase;

/**
 * @group Applications
 */
class ArchiveApplicationControllerTest extends TenantedTestCase
{
    /**
     * @test
     */
    public function it_archives_an_application(): void
    {
        $application = Application::factory()
            ->withOwner()
            ->review()
            ->create();

        $this
            ->actingAs($this->resolveActor('admin'))
            ->from(route('inertia.applications.drafts'))
            ->followingRedirects()
            ->post(route('inertia.applications.archive', [
                'application' => $application->guid,
            ]))
            ->assertInertiaHasNotification(NotificationType::Success)
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Applications/ListDraftsPage')
            );

        $this->assertNotNull($application->refresh()->archived_at);
    }

    /**
     * @test
     */
    public function it_doesnt_archive_an_application_if_unauthorized(): void
    {
        $application = Application::factory()
            ->review()
            ->create([
                'owner_user_id' => $this->resolveActor('admin')->id,
            ]);

        $this
            ->actingAs($this->resolveActor('user'))
            ->from(route('inertia.applications.drafts'))
            ->followingRedirects()
            ->post(route('inertia.applications.archive', [
                'application' => $application->guid,
            ]))
            ->assertForbidden();

        $this->assertNull($application->refresh()->archived_at);
    }

    /**
     * @test
     */
    public function it_doesnt_archive_a_non_existent_application(): void
    {
        $this
            ->actingAs($this->resolveActor('user'))
            ->from(route('inertia.applications.drafts'))
            ->followingRedirects()
            ->post(route('inertia.applications.archive', [
                'application' => 'blah blah',
            ]))
            ->assertNotFound();
    }
}
