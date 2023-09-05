<?php

declare(strict_types=1);

namespace Tests\Browser;

use App\Models\Application\Group;
use Laravel\Dusk\Browser;
use Tests\Browser\Pages\GroupSettingsPage;
use Tests\Browser\Pages\UserSettingsPage;
use Tests\TenantedDuskTestCase;

/**
 * @group Browser
 */
class SettingsTest extends TenantedDuskTestCase
{
    /**
     * @test
     */
    public function it_changes_and_saves_groups(): void
    {
        $user = $this->resolveActor('user');
        $group = Group::factory()->create([
            'name' => 'Another Group',
        ]);
        $user->groups()->save($group);

        $this->browse(function (Browser $browser) use ($user, $group) {
            $browser
                ->loginAs($user)
                ->visit(new UserSettingsPage)
                ->assertDefaultGroupIs('Testing Group')
                ->selectGroup('Another Group')
                ->assertDefaultGroupIs('Another Group')
                ->visit(route('inertia.settings.group.index'))
                ->on(new GroupSettingsPage($group->id))
                ->assertSelectedGroupIs('Another Group')
                ->selectGroup('Testing Group')
                ->on(new GroupSettingsPage(1))
                ->assertSelectedGroupIs('Testing Group');
        });
    }
}
