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
        $originationFee = 1000;
        $customerDiscountRate = 1.0;

        $this
            ->actingAs($this->user)
            ->from(route('inertia.settings.group', $this->group->id))
            ->followingRedirects()
            ->put(route('inertia.settings.group.widget.update', 1), [
                'origination_fee' => $originationFee,
                'customer_discount_rate' => $customerDiscountRate,
            ])
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Settings/GroupSettingsPage')
                ->where('notification.type', 'success')
                ->where('notification.title', 'Group Settings Updated')
                ->where('notification.message', 'The group settings were successfully updated')
            );

        $group = Group::find(1);

        $this->assertEquals($originationFee, $group->settings->widget->originationFee);
        $this->assertEquals($customerDiscountRate, $group->settings->widget->customerDiscountRate);
    }

    /** @test */
    public function it_returns_forbidden_response_if_user_not_authorized()
    {
        $originationFee = 1000;
        $customerDiscountRate = 1.0;

        $this
            ->actingAs($this->resolveActor('user'))
            ->from(route('inertia.settings.group', $this->group->id))
            ->followingRedirects()
            ->put(route('inertia.settings.group.widget.update', 1), [
                'origination_fee' => $originationFee,
                'customer_discount_rate' => $customerDiscountRate,
            ])
            ->assertForbidden();

        $group = Group::find(1);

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
            ])
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Settings/GroupSettingsPage')
                ->where('errors.origination_fee', 'The origination fee must be between 0 and 8000.')
                ->where('errors.customer_discount_rate', 'The customer discount rate must be between 0 and 2.00.')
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
}
