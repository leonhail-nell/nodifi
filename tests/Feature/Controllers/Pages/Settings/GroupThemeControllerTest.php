<?php

declare(strict_types=1);

namespace Tests\Feature\Controllers\Pages\Settings;

use App\Models\Application\Group;
use App\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia;
use Tests\TenantedTestCase;

/**
 * @group GroupSettings
 */
class GroupThemeControllerTest extends TenantedTestCase
{
    private User $user;

    private Group $group;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = $this->resolveActor('group_app_manager');
        $this->group = $this->user->groups->first();
    }

    /** @test */
    public function it_returns_ok_response()
    {
        $this
            ->actingAs($this->user)
            ->from(route('inertia.settings.group', $this->group->id))
            ->followingRedirects()
            ->put(route('inertia.settings.group.theme.update', 1), [
                'primary_colour' => '#A0A0A0',
                'secondary_colour' => '#B0B0B0',
                'tertiary_colour' => '#C0C0C0',
            ])
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Settings/GroupSettingsPage')
                ->where('notification.type', 'success')
                ->where('notification.title', 'Group Settings Updated')
                ->where('notification.message', 'The group settings were successfully updated')
            );

        $group = Group::find(1);

        $this->assertEquals('#A0A0A0', $group->settings->theme->primaryColour);
        $this->assertEquals('#B0B0B0', $group->settings->theme->secondaryColour);
        $this->assertEquals('#C0C0C0', $group->settings->theme->tertiaryColour);
    }

    /** @test */
    public function it_returns_forbidden_response_if_user_not_authorized()
    {
        $this
            ->actingAs($this->resolveActor('user'))
            ->from(route('inertia.settings.group', $this->group->id))
            ->followingRedirects()
            ->put(route('inertia.settings.group.theme.update', 1), [
                'primary_colour' => '#A0A0A0',
                'secondary_colour' => '#A0A0A0',
                'tertiary_colour' => '#A0A0A0',
            ])
            ->assertForbidden();

        $group = Group::find(1);

        $this->assertNull($group->settings->theme->primaryColour);
        $this->assertNull($group->settings->theme->secondaryColour);
        $this->assertNull($group->settings->theme->tertiaryColour);
    }

    /** @test */
    public function it_returns_errors_when_colours_not_valid_hex()
    {
        $this
            ->actingAs($this->user)
            ->from(route('inertia.settings.group', $this->group->id))
            ->followingRedirects()
            ->put(route('inertia.settings.group.theme.update', 1), [
                'primary_colour' => '#',
                'secondary_colour' => '#',
                'tertiary_colour' => '#',
            ])
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Settings/GroupSettingsPage')
                ->where('errors.primary_colour', 'Value is not a valid hex code')
                ->where('errors.secondary_colour', 'Value is not a valid hex code')
                ->where('errors.tertiary_colour', 'Value is not a valid hex code')
            );

        $group = Group::find(1);

        $this->assertNull($group->settings->theme->primaryColour);
        $this->assertNull($group->settings->theme->secondaryColour);
        $this->assertNull($group->settings->theme->tertiaryColour);
    }

    /** @test */
    public function it_returns_ok_response_for_null_values()
    {
        $this
            ->actingAs($this->user)
            ->from(route('inertia.settings.group', $this->group->id))
            ->followingRedirects()
            ->put(route('inertia.settings.group.theme.update', 1), [
                'primary_colour' => null,
                'secondary_colour' => null,
                'tertiary_colour' => null,
            ])
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Settings/GroupSettingsPage')
                ->where('notification.type', 'success')
                ->where('notification.title', 'Group Settings Updated')
                ->where('notification.message', 'The group settings were successfully updated')
            );

        $group = Group::find(1);

        $this->assertNull($group->settings->theme->primaryColour);
        $this->assertNull($group->settings->theme->secondaryColour);
        $this->assertNull($group->settings->theme->tertiaryColour);
    }

    /** @test */
    public function it_partially_updates_theme_when_logo_path_present()
    {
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
                ->where('notification.type', 'success')
                ->where('notification.title', 'Group Settings Updated')
                ->where('notification.message', 'The group settings were successfully updated')
            );

        // Update theme
        $this
            ->actingAs($this->user)
            ->from(route('inertia.settings.group', $this->group->id))
            ->followingRedirects()
            ->put(route('inertia.settings.group.theme.update', 1), [
                'primary_colour' => '#A0A0A0',
                'secondary_colour' => '#B0B0B0',
                'tertiary_colour' => '#C0C0C0',
            ])
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Settings/GroupSettingsPage')
                ->where('notification.type', 'success')
                ->where('notification.title', 'Group Settings Updated')
                ->where('notification.message', 'The group settings were successfully updated')
            );

        $group = Group::find(1);

        $this->assertEquals('#A0A0A0', $group->settings->theme->primaryColour);
        $this->assertEquals('#B0B0B0', $group->settings->theme->secondaryColour);
        $this->assertEquals('#C0C0C0', $group->settings->theme->tertiaryColour);

        // Assert logo path has not been mutated / deleted
        Storage::assertExists($group->settings->theme->logoPath);
    }
}
