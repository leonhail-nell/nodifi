<?php

declare(strict_types=1);
use App\Actions\Group\UpdateGroupLogo;
use App\Models\Application\Group;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia;
use Mockery\MockInterface;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('GroupSettings');

it('returns error with file size under 1 byte', function () {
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
            ->where('errors.logo', 'The logo field must be between 1 and 2000000 kilobytes.')
        );
});

it('returns error with  file size over 2 megabyte', function () {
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
            ->where('errors.logo', 'The logo field must be between 1 and 2000000 kilobytes.')
        );
});

it('uploads file and returns success notification', function () {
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
});

it('deletes file and returns success notification', function () {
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

    expect($group->settings->theme->logoPath)->toBeNull();

    Storage::assertMissing($group->settings->theme->logoPath);
});

it('fails to delete file and returns failed notification', function () {
    Storage::partialMock()->makePartial();

    Storage::shouldReceive('delete')
        ->once()
        ->andReturnFalse();

    Storage::shouldReceive('url')
        ->andReturn('');

    $user = $this->resolveActor('group_app_manager');

    $group = $user->groups->first();
    $group->settings->theme->logoPath = 'foo';
    $group->save();

    $this
        ->actingAs($user)
        ->from(route('inertia.settings.group', $group->id))
        ->followingRedirects()
        ->delete(route('inertia.settings.group.logo.store', $group->id))
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('Settings/GroupSettingsPage')
            ->where('notification.type', 'error')
            ->where('notification.title', 'Group Settings Failed To Update')
            ->where('notification.message', 'Something went wrong, please try again.')
        );

    expect($group->settings->theme->logoPath)->toEqual('foo');
});

it('fails to upload file and returns failed notification', function () {
    Storage::fake();

    $this->partialMock(UpdateGroupLogo::class, function (MockInterface $mock) {
        $mock->shouldAllowMockingProtectedMethods();
        $mock->shouldReceive('storeLogo')->once()->andReturnFalse();
    });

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
            ->where('notification.type', 'error')
            ->where('notification.title', 'Group Settings Failed To Update')
            ->where('notification.message', 'Something went wrong, please try again.')
        );

    expect(Group::find(1)->settings->theme->logoPath)->toBeNull();

    Storage::assertDirectoryEmpty("groups/{$user->groups->first()->slug}/logos");
});

it('forbids if user cannot update group', function () {
    Storage::fake();

    $file = UploadedFile::fake()->create('group_logo.png', 500);

    $this
        ->actingAs($this->resolveActor('user'))
        ->post(route('inertia.settings.group.logo.store', Group::factory()->create()->id), [
            'logo' => $file,
        ])
        ->assertForbidden();
});
