<?php

declare(strict_types=1);

namespace Tests\Feature\Controllers\Pages\Applications;

use App\Enums\LenderSlug;
use App\Models\Application\Application;
use Database\Seeders\Scenarios\CompanyWithPrivateMotorVehicleSale;
use Storage;
use Tests\TenantedTestCase;

/**
 * @group Applications
 */
class PrintApplicationControllerTest extends TenantedTestCase
{
    /**
     * @test
     */
    public function it_prints_an_application(): void
    {
        Storage::fake();

        $application = $this->seedScenario(CompanyWithPrivateMotorVehicleSale::class, LenderSlug::Westpac);

        $this
            ->actingAs($this->resolveActor('admin'))
            ->followingRedirects()
            ->get(route('inertia.applications.print', [
                'application' => $application->guid,
            ]))
            ->assertOk()
            ->assertDownload(sprintf('%s.pdf', $application->applicationName()));
    }

    /**
     * @test
     */
    public function it_doesnt_print_if_unauthorized(): void
    {
        $application = Application::factory()->create([
            'owner_user_id' => $this->resolveActor('admin')->id,
        ]);

        $this
            ->actingAs($this->resolveActor('user'))
            ->followingRedirects()
            ->get(route('inertia.applications.print', [
                'application' => $application->guid,
            ]))
            ->assertForbidden();
    }

    /**
     * @test
     */
    public function it_doesnt_print_if_application_not_found(): void
    {
        $this
            ->actingAs($this->resolveActor('user'))
            ->followingRedirects()
            ->get(route('inertia.applications.print', [
                'application' => 'asdf',
            ]))
            ->assertNotFound();
    }
}
