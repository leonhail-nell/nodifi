<?php

declare(strict_types=1);

use App\Enums\LenderSlug;
use App\Models\Application\Application;
use Database\Seeders\Scenarios\CompanyWithPrivateMotorVehicleSale;
use Inertia\Testing\AssertableInertia;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Applications');

it('clones an application', function () {
    $application = $this->seedScenario(CompanyWithPrivateMotorVehicleSale::class, LenderSlug::Westpac);

    $this
        ->actingAs($this->resolveActor('admin'))
        ->followingRedirects()
        ->post(route('inertia.applications.clone', [
            'application' => $application->guid,
        ]))
        ->assertInertia(
            fn (AssertableInertia $page) => $page
                ->component('Applications/LoanDetailsPage')
        );

    expect(Application::count())->toEqual(2);
});

it('doesnt clone an application when unauthorized', function () {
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

    expect(Application::count())->toEqual(1);
});

it('doesnt clone non existent application', function () {
    $this
        ->actingAs($this->resolveActor('admin'))
        ->followingRedirects()
        ->post(route('inertia.applications.clone', [
            'application' => 'life is empty and meaningless',
        ]))
        ->assertNotFound();

    expect(Application::count())->toEqual(0);
});
