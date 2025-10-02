<?php

declare(strict_types=1);

use App\Enums\Widget\Target;
use App\Models\Application\Group;
use Inertia\Testing\AssertableInertia;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('GroupSettings');

beforeEach(function () {
    $this->user = $this->resolveActor('group_app_manager');
    $this->group = $this->user->groups->first();
});

it('returns ok response', function () {
    $this
        ->actingAs($this->user)
        ->from(route('inertia.settings.group', $this->group->id))
        ->followingRedirects()
        ->put(route('inertia.settings.group.widget.update', 1), [
            'origination_fee' => 1000,
            'customer_discount_rate' => 1.0,
            'target' => 'Invite Applicant',
        ])
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('Settings/GroupSettingsPage')
            ->where('notification.type', 'success')
            ->where('notification.title', 'Group Settings Updated')
            ->where('notification.message', 'The group settings were successfully updated')
        );

    $group = Group::find(1);

    expect($group->settings->widget->originationFee)->toEqual(1000);
    expect($group->settings->widget->customerDiscountRate)->toEqual(1.0);
    expect($group->settings->widget->target)->toEqual(Target::Invite);
});

it('returns forbidden response if user not authorized', function () {
    $group = Group::factory()->create();

    $this
        ->actingAs($this->resolveActor('user'))
        ->put(route('inertia.settings.group.widget.update', $group->id), [
            'origination_fee' => 100,
            'customer_discount_rate' => 1.00,
            'target' => 'Invite Applicant',
        ])
        ->assertForbidden();

    expect($group->settings->widget->originationFee)->toBeNull();
    expect($group->settings->widget->customerDiscountRate)->toBeNull();
});

it('returns errors when request not valid', function () {
    $this
        ->actingAs($this->user)
        ->from(route('inertia.settings.group', $this->group->id))
        ->followingRedirects()
        ->put(route('inertia.settings.group.widget.update', 1), [
            'origination_fee' => 9000,
            'customer_discount_rate' => 2.50,
            'target' => 'Not a Target',
        ])
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('Settings/GroupSettingsPage')
        )
        ->assertInertiaHasErrors(
            'origination_fee',
            'customer_discount_rate',
            'target',
        );

    $group = Group::find(1);

    expect($group->settings->widget->originationFee)->toBeNull();
    expect($group->settings->widget->customerDiscountRate)->toBeNull();
});

it('returns errors when request values null', function () {
    $this
        ->actingAs($this->user)
        ->from(route('inertia.settings.group', $this->group->id))
        ->followingRedirects()
        ->put(route('inertia.settings.group.widget.update', 1), [
            'origination_fee' => null,
            'customer_discount_rate' => null,
        ])
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('Settings/GroupSettingsPage')
            ->where('errors.origination_fee', 'The origination fee field must be a number.')
            ->where('errors.customer_discount_rate', 'The customer discount rate field must be a number.')
        );

    $group = Group::find(1);

    expect($group->settings->widget->originationFee)->toBeNull();
    expect($group->settings->widget->customerDiscountRate)->toBeNull();
});

it('hides submit invite if user is not internal', function () {
    $user = $this->resolveActor('group_app_manager');

    $this
        ->actingAs($user)
        ->get(route('inertia.settings.group', $user->groups->first()->id))
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('Settings/GroupSettingsPage')
            ->whereNot('widgetTargets', Target::SubmitInvite->value)
        );
});

it('shows submit invite if user is internal', function () {
    $user = $this->resolveActor('group_app_manager');
    $user->email = 'test@nodifi.com.au';
    $user->save();

    $this
        ->actingAs($user)
        ->get(route('inertia.settings.group', $user->groups->first()->id))
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('Settings/GroupSettingsPage')
            ->whereContains('widgetTargets', Target::SubmitInvite->value)
        );
});
