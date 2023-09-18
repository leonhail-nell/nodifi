<?php

declare(strict_types=1);

namespace Tests\Feature\Controllers\Pages\Applications;

use App\Models\Application\Application;
use Tests\TenantedTestCase;

/**
 * @group Applications
 */
class InviteApplicantControllerTest extends TenantedTestCase
{
    /**
     * @test
     */
    public function it_can_invite_an_applicant()
    {
        $application = Application::factory()->create();

        $this->actingAs($this->resolveActor('admin'))
            ->followingRedirects()
            ->put(route('inertia.applications.invite', [
                'application' => $application->guid,
            ]), [
                'email' => 'test@email.com',
            ])
            ->assertOk();
    }

    /**
     * @test
     */
    public function it_fails_when_inviting_an_applicant_without_permissions()
    {
        $application = Application::factory()->create();

        $this->actingAs($this->resolveActor('user'))
            ->followingRedirects()
            ->put(route('inertia.applications.invite', [
                'application' => $application->guid,
            ]), [
                'email' => 'test@email.com',
            ])
            ->assertForbidden();
    }
}
