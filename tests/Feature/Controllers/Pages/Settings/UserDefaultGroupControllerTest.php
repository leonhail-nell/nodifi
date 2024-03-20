<?php

declare(strict_types=1);

use App\Models\Application\Group;
use Inertia\Testing\AssertableInertia;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('GroupSettings');

it('redirects after updating default group', function () {
    $user = $this->resolveActor('user');
    $group = Group::factory()->create();
    $user->groups()->save($group);

    $this
        ->actingAs($user)
        ->from(route('inertia.settings.user'))
        ->followingRedirects()
        ->put(route('inertia.settings.user.default-group.update', [
            'default_group_id' => $group->id,
            'redirect' => true,
        ]))
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('Settings/UserSettingsPage')
        );

    expect($user->refresh()->default_group_id)->toEqual($group->id);
});

it('updates default group', function () {
    $user = $this->resolveActor('group_app_manager');
    $group = Group::factory()->create();
    $user->groups()->save($group);

    $this
        ->actingAs($user)
        ->from(route('inertia.settings.user'))
        ->followingRedirects()
        ->put(route('inertia.settings.user.default-group.update', [
            'default_group_id' => $group->id,
        ]))
        ->assertOk();

    expect($user->refresh()->default_group_id)->toEqual($group->id);
});

it('shows error on bad request', function () {
    $user = $this->resolveActor('group_app_manager');
    $user->defaultGroup()->delete();
    $group = Group::factory()->create();
    $user->groups()->save($group);

    $this
        ->actingAs($user)
        ->from(route('inertia.settings.user'))
        ->followingRedirects()
        ->put(route('inertia.settings.user.default-group.update', [
            'default_group_id' => 999,
            'redirect' => true,
        ]))
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('Settings/UserSettingsPage')
        )
        ->assertInertiaHasErrors('default_group_id');

    expect($user->refresh()->default_group_id)->toBeNull();
});

it('forbids on unauthorized request', function () {
    $user = $this->resolveActor('group_app_manager');
    $user->defaultGroup()->delete();
    $group = Group::factory()->create();

    $this
        ->actingAs($user)
        ->from(route('inertia.settings.user'))
        ->followingRedirects()
        ->put(route('inertia.settings.user.default-group.update', [
            'default_group_id' => $group->id,
            'redirect' => true,
        ]))
        ->assertForbidden();

    expect($user->refresh()->default_group_id)->toBeNull();
});
