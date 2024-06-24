<?php

declare(strict_types=1);

use App\Enums\NotificationType;
use App\Models\Application\Application;
use Illuminate\Support\Facades\Event;
use Inertia\Testing\AssertableInertia;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Applications');

beforeEach(function () {
    Event::fake();
});

it('displays the withdraw page', function () {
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
        ->assertInertia(
            fn (AssertableInertia $page) => $page
                ->component('Applications/WithdrawPage')
                ->has('application')
        );
});

it('doesnt display the withdraw page when unauthorized', function () {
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
});

it('withdraws an application', function () {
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
        ->assertInertia(
            fn (AssertableInertia $page) => $page
                ->component('Applications/ListSubmissionsPage')
        );

    expect($application->fileNotes)->toHaveCount(1);
});

it('doesnt withdraw an application when unauthorized', function () {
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

    expect($application->fileNotes)->toHaveCount(0);
});

it('fails when invalid data is sent', function () {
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

    expect($application->fileNotes)->toHaveCount(0);
});
