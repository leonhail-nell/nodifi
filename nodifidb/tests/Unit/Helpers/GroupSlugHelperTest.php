<?php

namespace Tests\Unit\Helpers;

use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Auth;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class GroupSlugHelperTest extends TenantedTestCase
{
    use WithFaker;

    /** @test */
    public function should_return_a_valid_active_theme_slug_from_application()
    {
        /** @var \App\Models\Application\Theme */
        $emailTheme = FactoryHelpers::factory('themes')->create();

        /** @var \App\Models\Application\Application */
        $application = FactoryHelpers::factory('applications')->states('grouped')->create();

        $application->group->activeEmailTheme()->associate($emailTheme);

        $this->assertSame($emailTheme->slug, getGroupSlug([
            'application' => $application,
        ]));
    }

    /** @test */
    public function should_return_null_when_no_active_theme_slug_is_found_from_application()
    {
        /** @var \App\Models\Application\Application */
        $application = FactoryHelpers::factory('applications')->states('grouped')->create();

        $this->assertNull(getGroupSlug([
            'application' => $application,
        ]));
    }

    /** @test */
    public function should_return_authenticated_users_group_active_email_theme_slug_when_application_is_not_present()
    {
        /** @var \App\Models\Application\Group */
        $group = FactoryHelpers::factory('groups')->states('with-email-theme')->create();

        /** @var \App\User */
        $user = $this->resolveActor('admin');

        $user->groups()->sync([$group->id]);

        Auth::login($user);

        $this->assertSame($group->activeEmailTheme->slug, getGroupSlug());
    }

    /** @test */
    public function should_return_null_when_group_is_not_set_to_authenticated_user()
    {
        /** @var \App\User */
        $user = $this->resolveActor('admin');

        Auth::login($user);

        $this->assertNull(getGroupSlug());
    }

    /** @test */
    public function should_return_null_when_no_active_email_theme_found_from_authenticated_user()
    {
        $group = FactoryHelpers::factory('groups')->create();

        /** @var \App\User */
        $user = $this->resolveActor('admin');

        $user->groups()->sync([$group->id]);

        Auth::login($user);

        $this->assertNull(getGroupSlug());
    }

    /** @test */
    public function should_return_null_when_no_authenticated_user_or_application_is_set()
    {
        $this->assertNull(getGroupSlug());
    }

    /** @test */
    public function should_prioritise_application_group_slug_when_authenticated_user_and_application_are_present()
    {
        /** @var \App\Models\Application\Theme */
        $appEmailTheme = FactoryHelpers::factory('themes')->create([
            'id' => $this->faker->numerify('#####'),
        ]);

        /** @var \App\Models\Application\Application */
        $application = FactoryHelpers::factory('applications')->states('grouped')->create();

        $application->group->activeEmailTheme()->associate($appEmailTheme);

        /** @var \App\Models\Application\Group */
        $group = FactoryHelpers::factory('groups')->states('with-email-theme')->create();

        /** @var \App\User */
        $user = $this->resolveActor('admin');

        $user->groups()->sync([$group->id]);

        Auth::login($user);

        $this->assertSame($appEmailTheme->slug, getGroupSlug([
            'application' => $application,
        ]));
    }

    /** @test */
    public function should_return_authenticated_users_first_group_active_email_theme_slug_when_application_is_not_present()
    {
        /** @var \App\Models\Application\Group */
        $group = FactoryHelpers::factory('groups')->states('with-email-theme')->create();

        /** @var \App\Models\Application\Group */
        $group2 = FactoryHelpers::factory('groups')->states('with-email-theme')->create();

        /** @var \App\User */
        $user = $this->resolveActor('admin');

        $user->groups()->sync([$group->id, $group2->id]);

        Auth::login($user);

        $this->assertSame($group->activeEmailTheme->slug, getGroupSlug());
    }
}
