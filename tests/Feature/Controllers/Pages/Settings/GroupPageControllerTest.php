<?php

declare(strict_types=1);

namespace Tests\Feature\Controllers\Pages\Settings;

use Inertia\Testing\AssertableInertia;
use Tests\TenantedTestCase;

/**
 * @group GroupSettings
 */
class GroupPageControllerTest extends TenantedTestCase
{
    /** @test */
    public function it_returns_ok_response()
    {
        $this
            ->actingAs($this->resolveActor('admin'))
            ->get(route('inertia.settings.group'))
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Settings/GroupSettingsPage')
                ->has('lenders')
                ->has('groups')
            );
    }
}
