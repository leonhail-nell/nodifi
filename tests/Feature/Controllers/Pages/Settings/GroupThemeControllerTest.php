<?php

declare(strict_types=1);

use App\Enums\NotificationType;
use App\Models\Application\Group;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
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
        ->put(route('inertia.settings.group.theme.update', 1), [
            'primary_colour' => '#A0A0A0',
            'secondary_colour' => '#B0B0B0',
            'tertiary_colour' => '#C0C0C0',
            'sidebar_colour' => '#E8E8E8',
            'sidebar_text_colour' => '#000000',
        ])
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('Settings/GroupSettingsPage')
        )
        ->assertInertiaHasNotification(NotificationType::Success);

    $group = Group::find(1);

    expect($group->settings->theme->primaryColour)->toEqual('#A0A0A0');
    expect($group->settings->theme->secondaryColour)->toEqual('#B0B0B0');
    expect($group->settings->theme->tertiaryColour)->toEqual('#C0C0C0');
    expect($group->settings->theme->sidebarColour)->toEqual('#E8E8E8');
    expect($group->settings->theme->sidebarTextColour)->toEqual('#000000');
});

it('returns forbidden response if user not authorized', function () {
    $group = Group::factory()->create();

    $this
        ->actingAs($this->resolveActor('user'))
        ->followingRedirects()
        ->put(route('inertia.settings.group.theme.update', $group->id), [
            'primary_colour' => '#A0A0A0',
            'secondary_colour' => '#A0A0A0',
            'tertiary_colour' => '#A0A0A0',
            'sidebar_colour' => '#E8E8E8',
            'sidebar_text_colour' => '#000000',
        ])
        ->assertForbidden();

    expect($group->settings->theme->primaryColour)->toBeNull();
    expect($group->settings->theme->secondaryColour)->toBeNull();
    expect($group->settings->theme->tertiaryColour)->toBeNull();
    expect($group->settings->theme->sidebarColour)->toBeNull();
    expect($group->settings->theme->sidebarTextColour)->toBeNull();
});

it('returns errors when colours not valid hex', function () {
    $this
        ->actingAs($this->user)
        ->from(route('inertia.settings.group', $this->group->id))
        ->followingRedirects()
        ->put(route('inertia.settings.group.theme.update', 1), [
            'primary_colour' => '#',
            'secondary_colour' => '#',
            'tertiary_colour' => '#',
            'sidebar_colour' => '#',
            'sidebar_text_colour' => '#',
        ])
        ->assertOk()
        ->assertInertia(
            fn (AssertableInertia $page) => $page
                ->component('Settings/GroupSettingsPage')
                ->where('errors.primary_colour', 'Value is not a valid hex code')
                ->where('errors.secondary_colour', 'Value is not a valid hex code')
                ->where('errors.tertiary_colour', 'Value is not a valid hex code')
                ->where('errors.sidebar_colour', 'Value is not a valid hex code')
                ->where('errors.sidebar_text_colour', 'Value is not a valid hex code')
        );

    $group = Group::find(1);

    expect($group->settings->theme->primaryColour)->toBeNull();
    expect($group->settings->theme->secondaryColour)->toBeNull();
    expect($group->settings->theme->tertiaryColour)->toBeNull();
    expect($group->settings->theme->sidebarColour)->toBeNull();
    expect($group->settings->theme->sidebarTextColour)->toBeNull();
});

it('returns ok response for null values', function () {
    $this
        ->actingAs($this->user)
        ->from(route('inertia.settings.group', $this->group->id))
        ->followingRedirects()
        ->put(route('inertia.settings.group.theme.update', 1), [
            'primary_colour' => null,
            'secondary_colour' => null,
            'tertiary_colour' => null,
            'sidebar_colour' => null,
            'sidebar_text_colour' => null,
        ])
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('Settings/GroupSettingsPage')
        )
        ->assertInertiaHasNotification(NotificationType::Success);

    $group = Group::find(1);

    expect($group->settings->theme->primaryColour)->toBeNull();
    expect($group->settings->theme->secondaryColour)->toBeNull();
    expect($group->settings->theme->tertiaryColour)->toBeNull();
    expect($group->settings->theme->sidebarColour)->toBeNull();
    expect($group->settings->theme->sidebarTextColour)->toBeNull();
});

it('partially updates theme when logo path present', function () {
    Storage::fake();

    $file = UploadedFile::fake()->create('group_logo.png', 500);

    // Upload File
    $this
        ->actingAs($this->user)
        ->from(route('inertia.settings.group', $this->group->id))
        ->followingRedirects()
        ->post(route('inertia.settings.group.logo.store', 1), [
            'logo' => $file,
        ])
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('Settings/GroupSettingsPage')
        )
        ->assertInertiaHasNotification(NotificationType::Success);

    // Update theme
    $this
        ->actingAs($this->user)
        ->from(route('inertia.settings.group', $this->group->id))
        ->followingRedirects()
        ->put(route('inertia.settings.group.theme.update', 1), [
            'primary_colour' => '#A0A0A0',
            'secondary_colour' => '#B0B0B0',
            'tertiary_colour' => '#C0C0C0',
            'sidebar_colour' => '#E8E8E8',
            'sidebar_text_colour' => '#000000',
        ])
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('Settings/GroupSettingsPage')
        )
        ->assertInertiaHasNotification(NotificationType::Success);

    $group = Group::find(1);

    expect($group->settings->theme->primaryColour)->toEqual('#A0A0A0');
    expect($group->settings->theme->secondaryColour)->toEqual('#B0B0B0');
    expect($group->settings->theme->tertiaryColour)->toEqual('#C0C0C0');
    expect($group->settings->theme->sidebarColour)->toEqual('#E8E8E8');
    expect($group->settings->theme->sidebarTextColour)->toEqual('#000000');

    // Assert logo path has not been mutated / deleted
    Storage::assertExists($group->settings->theme->logoPath);
});
