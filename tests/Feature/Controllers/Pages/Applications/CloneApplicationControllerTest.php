<?php

declare(strict_types=1);

namespace Tests\Feature\Controllers\Pages\Applications;

use App\Enums\LenderSlug;
use App\Enums\NotificationType;
use App\Models\Application\Application;
use Database\Seeders\Scenarios\CompanyWithPrivateMotorVehicleSale;
use Inertia\Testing\AssertableInertia;
use Tests\TenantedTestCase;

/**
 * @group Applications
 */
class CloneApplicationControllerTest extends TenantedTestCase
{
    /**
     * @test
     */
    public function it_clones_an_application(): void
    {
        $application = $this->seedScenario(CompanyWithPrivateMotorVehicleSale::class, LenderSlug::Westpac);

        $this
            ->actingAs($this->resolveActor('admin'))
            ->followingRedirects()
            ->post(route('inertia.applications.clone', [
                'application' => $application->guid,
            ]))
            ->assertInertiaHasNotification(NotificationType::Success)
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Applications/ApplicationPage')
            );

        $this->assertEquals(2, Application::count());
    }

    /**
     * @test
     */
    public function it_doesnt_clone_an_application_when_unauthorized(): void
    {
        $application = $this->seedScenario(CompanyWithPrivateMotorVehicleSale::class, LenderSlug::Westpac);
        $application->update([
            'owner_user_id' => $this->resolveActor('admin')->id,
        ]);

        $this
            ->actingAs($this->resolveActor('user'))
            ->followingRedirects()
            ->post(route('inertia.applications.clone', [
                'application' => $application->guid,
            ]))
            ->assertForbidden();

        $this->assertEquals(1, Application::count());
    }

    /**
     * @test
     */
    public function it_doesnt_clone_non_existent_application(): void
    {
        $this
            ->actingAs($this->resolveActor('admin'))
            ->followingRedirects()
            ->post(route('inertia.applications.clone', [
                'application' => 'life is empty and meaningless',
            ]))
            ->assertNotFound();

        $this->assertEquals(0, Application::count());
    }
}
