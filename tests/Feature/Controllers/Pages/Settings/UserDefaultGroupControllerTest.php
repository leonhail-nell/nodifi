<?php

declare(strict_types=1);

namespace Tests\Feature\Controllers\Pages\Settings;

use App\Models\Application\Group;
use Inertia\Testing\AssertableInertia;
use Tests\TenantedTestCase;

class UserDefaultGroupControllerTest extends TenantedTestCase
{
    /**
     * @test
     */
    public function it_redirects_after_updating_default_group(): void
    {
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

        $this->assertEquals($group->id, $user->refresh()->default_group_id);
    }

    /**
     * @test
     */
    public function it_updates_default_group(): void
    {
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

        $this->assertEquals($group->id, $user->refresh()->default_group_id);
    }

    /**
     * @test
     */
    public function it_shows_error_on_bad_request(): void
    {
        $user = $this->resolveActor('group_app_manager');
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

        $this->assertNull($user->refresh()->default_group_id);
    }

    /**
     * @test
     */
    public function it_forbids_on_unauthorized_request(): void
    {
        $user = $this->resolveActor('group_app_manager');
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

        $this->assertNull($user->refresh()->default_group_id);
    }
}
