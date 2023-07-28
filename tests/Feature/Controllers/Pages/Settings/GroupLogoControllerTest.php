<?php

declare(strict_types=1);

namespace Tests\Feature\Controllers\Pages\Settings;

use App\Models\Application\Group;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia;
use Tests\TenantedTestCase;

/**
 * @group GroupSettings
 */
class GroupLogoControllerTest extends TenantedTestCase
{
    /** @test */
    public function it_returns_error_with_file_size_under_1_byte()
    {
        $file = UploadedFile::fake()->create('group_logo.png', 0);
        $user = $this->resolveActor('group_app_manager');

        $this
            ->actingAs($user)
            ->from(route('inertia.settings.group', $user->groups->first()->id))
            ->followingRedirects()
            ->post(route('inertia.settings.group.logo.store', $user->groups->first()->id), [
                'logo' => $file,
            ])
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Settings/GroupSettingsPage')
                ->where('errors.logo', 'The logo must be between 1 and 2000000 kilobytes.')
            );
    }

    /** @test */
    public function it_returns_error_with__file_size_over_2_megabyte()
    {
        $file = UploadedFile::fake()->create('group_logo.png', 2000001);
        $user = $this->resolveActor('group_app_manager');

        $this
            ->actingAs($user)
            ->from(route('inertia.settings.group', $user->groups->first()->id))
            ->followingRedirects()
            ->post(route('inertia.settings.group.logo.store', $user->groups->first()->id), [
                'logo' => $file,
            ])
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Settings/GroupSettingsPage')
                ->where('errors.logo', 'The logo must be between 1 and 2000000 kilobytes.')
            );
    }

    /** @test */
    public function it_uploads_file_and_returns_success_notification()
    {
        Storage::fake();

        $file = UploadedFile::fake()->create('group_logo.png', 500);
        $user = $this->resolveActor('group_app_manager');

        $this
            ->actingAs($user)
            ->from(route('inertia.settings.group', $user->groups->first()->id))
            ->followingRedirects()
            ->post(route('inertia.settings.group.logo.store', $user->groups->first()->id), [
                'logo' => $file,
            ])
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Settings/GroupSettingsPage')
                ->where('notification.type', 'success')
                ->where('notification.title', 'Group Settings Updated')
                ->where('notification.message', 'The group settings were successfully updated')
            );

        Storage::assertExists(Group::find(1)->settings->theme->logoPath);
    }

    /** @test */
    public function it_deletes_file_and_returns_success_notification()
    {
        Storage::fake();

        $file = UploadedFile::fake()->create('group_logo.png', 500);
        $user = $this->resolveActor('group_app_manager');

        $this
            ->actingAs($user)
            ->from(route('inertia.settings.group', $user->groups->first()->id))
            ->followingRedirects()
            ->post(route('inertia.settings.group.logo.store', $user->groups->first()->id), [
                'logo' => $file,
            ])
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Settings/GroupSettingsPage')
                ->where('notification.type', 'success')
                ->where('notification.title', 'Group Settings Updated')
                ->where('notification.message', 'The group settings were successfully updated')
            );

        $this
            ->actingAs($user)
            ->from(route('inertia.settings.group', $user->groups->first()->id))
            ->followingRedirects()
            ->delete(route('inertia.settings.group.logo.store', $user->groups->first()->id))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Settings/GroupSettingsPage')
                ->where('notification.type', 'success')
                ->where('notification.title', 'Group Settings Updated')
                ->where('notification.message', 'The group settings were successfully updated')
            );

        $group = Group::find(1);

        $this->assertNull($group->settings->theme->logoPath);

        Storage::assertMissing($group->settings->theme->logoPath);
    }
}
