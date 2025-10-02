<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Applications');

it('closes a won application', function () {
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

    expect($application->refresh()->stage)->toEqual(ApplicationStage::won());
});

it('closes a lost application', function () {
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

    expect($application->refresh()->stage)->toEqual(ApplicationStage::closedLost());
});

it('doesnt close an application when unauthorized', function () {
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

    expect($application->refresh()->status)->toEqual(ApplicationStatus::submitted());
});

it('doesnt close an application with bad request no stage', function () {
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

    expect($application->refresh()->status)->toEqual(ApplicationStatus::submitted());
});

it('doesnt close an application with bad request invalid stage', function () {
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

    expect(ApplicationStatus::submitted())->toEqual($application->refresh()->status);
});
