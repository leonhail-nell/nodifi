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
class UnarchiveApplicationControllerTest extends TenantedTestCase
{
    /**
     * @test
     */
    public function it_unarchives_an_application(): void
    {
        $application = Application::factory()
            ->withOwner()
            ->review()
            ->archived()
            ->create();

        $this
            ->actingAs($this->resolveActor('admin'))
            ->from(route('inertia.applications.archived'))
            ->followingRedirects()
            ->post(route('inertia.applications.unarchive', [
                'application' => $application->guid,
            ]))
            ->assertInertiaHasNotification(NotificationType::Success)
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Applications/ListArchivedPage')
            );

        $this->assertNull($application->refresh()->archived_at);
    }

    /**
     * @test
     */
    public function it_doesnt_unarchive_an_application_if_unauthorized(): void
    {
        $application = Application::factory()
            ->review()
            ->archived()
            ->create([
                'owner_user_id' => $this->resolveActor('admin')->id,
            ]);

        $this
            ->actingAs($this->resolveActor('user'))
            ->from(route('inertia.applications.archived'))
            ->followingRedirects()
            ->post(route('inertia.applications.archive', [
                'application' => $application->guid,
            ]))
            ->assertForbidden();

        $this->assertNotNull($application->refresh()->archived_at);
    }

    /**
     * @test
     */
    public function it_doesnt_unarchive_a_non_existent_application(): void
    {
        $this
            ->actingAs($this->resolveActor('user'))
            ->followingRedirects()
            ->post(route('inertia.applications.unarchive', [
                'application' => 'blah blah',
            ]))
            ->assertNotFound();
    }
}
