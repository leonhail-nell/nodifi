<?php

declare(strict_types=1);

use App\Enums\NotificationType;
use App\Models\Application\Application;
use Inertia\Testing\AssertableInertia;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Applications');

it('unarchives an application', function () {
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
        ->assertInertia(
            fn (AssertableInertia $page) => $page
                ->component('Applications/ListArchivedPage')
        );

    expect($application->refresh()->archived_at)->toBeNull();
});

it('doesnt unarchive an application if unauthorized', function () {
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

    expect($application->refresh()->archived_at)->not->toBeNull();
});

it('doesnt unarchive a non existent application', function () {
    $this
        ->actingAs($this->resolveActor('user'))
        ->followingRedirects()
        ->post(route('inertia.applications.unarchive', [
            'application' => 'blah blah',
        ]))
        ->assertNotFound();
});
