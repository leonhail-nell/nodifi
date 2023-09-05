<?php

declare(strict_types=1);

namespace Tests\Feature\Controllers\Pages\Settings;

use App\Models\Application\Group;
use App\User;
use Inertia\Testing\AssertableInertia;
use Tests\TenantedTestCase;

/**
 * @group GroupSettings
 */
class GroupTopSixLendersTest extends TenantedTestCase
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
    public function it_returns_valid_response_with_success_notification()
    {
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
                ],
            ])
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Settings/GroupSettingsPage')
                ->where('notification.type', 'success')
                ->where('notification.title', 'Group Settings Updated')
                ->where('notification.message', 'The group settings were successfully updated')
            );

        $this->assertEquals([2, 3, 4, 5, 6, 7], Group::find(1)->settings->lenders->topSix);
    }

    /** @test */
    public function it_returns_error_with_less_than_six_lenders()
    {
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

        $this->assertEmpty(Group::find(1)->settings->lenders->topSix);
    }

    /** @test */
    public function it_returns_error_with_more_than_six_lenders()
    {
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

        $this->assertEmpty(Group::find(1)->settings->lenders->topSix);
    }

    /** @test */
    public function it_returns_error_with_lender_that_does_not_exist()
    {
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

        $this->assertEmpty(Group::find(1)->settings->lenders->topSix);
    }

    /**
     * @test
     */
    public function it_returns_forbidden_response_if_user_not_authorized()
    {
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

        $this->assertEmpty($group->settings->lenders->topSix);
    }
}
