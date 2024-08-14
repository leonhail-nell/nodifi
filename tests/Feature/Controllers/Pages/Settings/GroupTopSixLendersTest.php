<?php

declare(strict_types=1);

use App\Models\Application\Group;
use Inertia\Testing\AssertableInertia;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('GroupSettings');

beforeEach(function () {
    $this->user = $this->resolveActor('group_app_manager');
    $this->group = $this->user->groups->first();
});

it('returns valid response with success notification', function () {
    $this
        ->actingAs($this->user)
        ->from(route('inertia.settings.group', $this->group->id))
        ->followingRedirects()
        ->put(route('inertia.settings.group.top-six-lenders.update', 1), [
            'lenders' => [
                ['name' => 'AMFF'],
                ['name' => 'ANZ'],
                ['name' => 'FirstMac'],
                ['name' => 'NAB'],
                ['name' => 'Plenti'],
                ['name' => 'Pepper'],
            ],
        ])
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('Settings/GroupSettingsPage')
            ->where('notification.type', 'success')
            ->where('notification.title', 'Group Settings Updated')
            ->where('notification.message', 'The group settings were successfully updated')
        );

    expect(Group::find(1)->settings->lenders->topSix)->toEqual([
        'AMFF', 'ANZ', 'FirstMac', 'NAB', 'Plenti', 'Pepper',
    ]);
});

it('returns error with less than six lenders', function () {
    $this
        ->actingAs($this->user)
        ->from(route('inertia.settings.group', $this->group->id))
        ->followingRedirects()
        ->put(route('inertia.settings.group.top-six-lenders.update', 1), [
            'lenders' => [
                ['id' => 2],
            ],
        ])
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('Settings/GroupSettingsPage')
            ->where('errors.lenders', 'The lenders must contain 6 items.')
        );

    expect(Group::find(1)->settings->lenders->topSix)->toBeEmpty();
});

it('returns error with more than six lenders', function () {
    $this
        ->actingAs($this->user)
        ->from(route('inertia.settings.group', $this->group->id))
        ->followingRedirects()
        ->put(route('inertia.settings.group.top-six-lenders.update', 1), [
            'lenders' => [
                ['id' => 2],
                ['id' => 3],
                ['id' => 4],
                ['id' => 5],
                ['id' => 6],
                ['id' => 7],
                ['id' => 8],
            ],
        ])
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('Settings/GroupSettingsPage')
            ->where('errors.lenders', 'The lenders must contain 6 items.')
        );

    expect(Group::find(1)->settings->lenders->topSix)->toBeEmpty();
});

it('returns error with lender that does not exist', function () {
    $this
        ->actingAs($this->user)
        ->from(route('inertia.settings.group', $this->group->id))
        ->followingRedirects()
        ->put(route('inertia.settings.group.top-six-lenders.update', 1), [
            'lenders' => [
                ['id' => 999],
                ['id' => 2],
                ['id' => 3],
                ['id' => 4],
                ['id' => 5],
                ['id' => 6],
            ],
        ])
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('Settings/GroupSettingsPage')
            ->where('errors', ['lenders.0.id' => 'The selected lenders.0.id is invalid.'])
        );

    expect(Group::find(1)->settings->lenders->topSix)->toBeEmpty();
});

it('returns forbidden response if user not authorized', function () {
    $group = Group::factory()->create();

    $this
        ->actingAs($this->resolveActor('user'))
        ->followingRedirects()
        ->put(route('inertia.settings.group.top-six-lenders.update', $group->id), [
            'lenders' => [
                ['id' => 2],
                ['id' => 3],
                ['id' => 4],
                ['id' => 5],
                ['id' => 6],
                ['id' => 7],
            ],
        ])
        ->assertForbidden();

    expect($group->settings->lenders->topSix)->toBeEmpty();
});
