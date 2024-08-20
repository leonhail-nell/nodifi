<?php

declare(strict_types=1);

use App\Enums\LenderSlug;
use App\Models\Application\Application;
use Database\Seeders\Scenarios\CompanyWithPrivateMotorVehicleSale;
use Illuminate\Support\Facades\Storage;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Applications');

it('prints an application', function () {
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
});

it('doesnt print if unauthorized', function () {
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
});

it('doesnt print if application not found', function () {
    $this
        ->actingAs($this->resolveActor('user'))
        ->followingRedirects()
        ->get(route('inertia.applications.print', [
            'application' => 'asdf',
        ]))
        ->assertNotFound();
});
