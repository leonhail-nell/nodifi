<?php

declare(strict_types=1);

namespace Tests\Feature\Controllers\Pages\Settings;

use App\Models\Application\Group;
use Inertia\Testing\AssertableInertia;
use Tests\TenantedTestCase;

/**
 * @group GroupSettings
 */
class GroupPageControllerTest extends TenantedTestCase
{
    /** @test */
    public function it_returns_ok_response_with_group_parameter()
    {
        $user = $this->resolveActor('user');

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
    }

    /** @test */
    public function it_returns_bad_response_with_group_parameter()
    {
        $user = $this->resolveActor('user');
        $groups = Group::factory()->count(1)->create();

        $this
            ->actingAs($user)
            ->get(route('inertia.settings.group', $groups->first()->id))
            ->assertForbidden();
    }

    /** @test */
    public function it_redirects_to_default_group()
    {
        $user = $this->resolveActor('user');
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
    }

    /** @test */
    public function it_redirects_to_users_first_group()
    {
        $user = $this->resolveActor('user');
        $groups = Group::factory()->count(3)->create();
        $user->groups()->sync($groups);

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
    }

    /** @test */
    public function it_returns_not_found_if_user_has_no_default_or_first_group()
    {
        $user = $this->resolveActor('user');
        $user->email = 'external@test.local';
        $user->groups()->sync(null);
        $user->save();

        $this
            ->actingAs($user)
            ->followingRedirects()
            ->get(route('inertia.settings.group.index'))
            ->assertNotFound();
    }

}
