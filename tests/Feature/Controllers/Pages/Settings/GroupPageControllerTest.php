<?php

declare(strict_types=1);

use App\Models\Application\Group;
use Inertia\Testing\AssertableInertia;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('GroupSettings');

it('returns ok response with group parameter', function () {
    $user = $this->resolveActor('group_app_manager');

    $this
        ->actingAs($user)
        ->get(route('inertia.settings.group', $user->groups->first()->id))
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('Settings/GroupSettingsPage')
            ->has('lenders')
            ->has('widgetScript')
            ->has('group')
            ->where('group.id', $user->groups->first()->id)
        );
});

it('returns bad response with group parameter', function () {
    $user = $this->resolveActor('group_app_manager');
    $groups = Group::factory()->count(1)->create();

    $this
        ->actingAs($user)
        ->get(route('inertia.settings.group', $groups->first()->id))
        ->assertForbidden();
});

it('redirects to default group', function () {
    $user = $this->resolveActor('group_app_manager');
    $groups = Group::factory()->count(3)->create();
    $user->groups()->sync($groups->first());
    $user->defaultGroup()->associate($groups->first())->save();

    $this
        ->actingAs($user)
        ->followingRedirects()
        ->get(route('inertia.settings.group.index'))
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('Settings/GroupSettingsPage')
            ->has('lenders')
            ->has('widgetScript')
            ->has('group')
            ->where('group.id', $groups->first()->id)
        );
});

it('redirects to users first group', function () {
    $user = $this->resolveActor('group_app_manager');
    $groups = Group::factory()->count(3)->create();
    $user->groups()->sync($groups);
    $user->defaultGroup()->associate($groups->first())->save();

    $this
        ->actingAs($user)
        ->followingRedirects()
        ->get(route('inertia.settings.group.index'))
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('Settings/GroupSettingsPage')
            ->has('lenders')
            ->has('widgetScript')
            ->has('group')
            ->where('group.id', $groups->first()->id)
        );
});

it('returns not found if user has no default or first group', function () {
    $user = $this->resolveActor('group_app_manager');
    $user->email = 'external@test.local';
    $user->groups()->sync(null);
    $user->defaultGroup()->delete();
    $user->save();

    $this
        ->actingAs($user)
        ->followingRedirects()
        ->get(route('inertia.settings.group.index'))
        ->assertNotFound();
});

it('returns forbidden if user is not a group app manager', function () {
    $user = $this->resolveActor('user');

    $this
        ->actingAs($user)
        ->followingRedirects()
        ->get(route('inertia.settings.group.index'))
        ->assertForbidden();
});
