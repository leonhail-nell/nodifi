<?php

declare(strict_types=1);

namespace Tests\Feature\Controllers\Pages\Settings;

use App\Enums\Widget\Target;
use App\Models\Application\Group;
use App\User;
use Inertia\Testing\AssertableInertia;
use Tests\TenantedTestCase;

/**
 * @group GroupSettings
 */
class GroupWidgetControllerTest extends TenantedTestCase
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

        $this->assertEquals(1000, $group->settings->widget->originationFee);
        $this->assertEquals(1.0, $group->settings->widget->customerDiscountRate);
        $this->assertEquals(Target::Invite, $group->settings->widget->target);
    }

    /** @test */
    public function it_returns_forbidden_response_if_user_not_authorized()
    {
        $group = Group::factory()->create();

        $this
            ->actingAs($this->resolveActor('user'))
            ->put(route('inertia.settings.group.widget.update', $group->id), [
                'origination_fee' => 100,
                'customer_discount_rate' => 1.00,
                'target' => 'Invite Applicant',
            ])
            ->assertForbidden();

        $this->assertNull($group->settings->widget->originationFee);
        $this->assertNull($group->settings->widget->customerDiscountRate);
    }

    /** @test */
    public function it_returns_errors_when_request_not_valid()
    {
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

        $this->assertNull($group->settings->widget->originationFee);
        $this->assertNull($group->settings->widget->customerDiscountRate);
    }

    /** @test */
    public function it_returns_errors_when_request_values_null()
    {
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
                ->where('errors.origination_fee', 'The origination fee must be a number.')
                ->where('errors.customer_discount_rate', 'The customer discount rate must be a number.')
            );

        $group = Group::find(1);

        $this->assertNull($group->settings->widget->originationFee);
        $this->assertNull($group->settings->widget->customerDiscountRate);
    }

    /** @test */
    public function it_hides_submit_invite_if_user_is_not_internal()
    {
        $user = $this->resolveActor('user');

        $this
            ->actingAs($user)
            ->get(route('inertia.settings.group', $user->groups->first()->id))
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Settings/GroupSettingsPage')
                ->whereNot('widgetTargets', Target::SubmitInvite->value)
            );
    }

    /** @test */
    public function it_shows_submit_invite_if_user_is_internal()
    {
        $user = $this->resolveActor('user');
        $user->email = 'test@nodifi.com.au';
        $user->save();

        $this
            ->actingAs($user)
            ->get(route('inertia.settings.group', $user->groups->first()->id))
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Settings/GroupSettingsPage')
                ->whereContains('widgetTargets', Target::SubmitInvite->value)
            );
    }

}
