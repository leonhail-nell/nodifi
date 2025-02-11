<?php

declare(strict_types=1);

namespace Tests\Browser;

use App\Models\Application\Group;
use Laravel\Dusk\Browser;
use PHPUnit\Framework\Attributes;
use Tests\Browser\Components\DefaultGroupModal;
use Tests\Browser\Pages\HomePage;
use Tests\TenantedDuskTestCase;

#[Attributes\Group('Browser')]
class SaveDefaultGroupTest extends TenantedDuskTestCase
{
    #[Attributes\Test]
    public function it_auto_selects_group_on_login(): void
    {
        $user = $this->resolveActor('user');
        $user->forceFill([
            'default_group_id' => null,
        ])->save();

        $this->browse(function (Browser $browser) use ($user) {
            $browser
                ->loginAs($user)
                ->visit(new HomePage());
        });

        $this->assertEquals(1, $user->refresh()->default_group_id);
    }

    #[Attributes\Test]
    public function it_selects_a_group_manually(): void
    {
        $user = $this->resolveActor('group_app_manager');
        $user->forceFill([
            'default_group_id' => null,
        ])->save();
        $user->groups()->save(Group::factory()->create([
            'id' => 999,
            'name' => 'Second Group',
        ]));

        $this->browse(function (Browser $browser) use ($user) {
            $browser
                ->loginAs($user)
                ->visit(new HomePage())
                ->within(new DefaultGroupModal(), fn (Browser $browser) => $browser
                    ->selectGroup('Second Group')
                    ->confirm()
                );
        });

        $this->assertEquals(999, $user->refresh()->default_group_id);
    }
}
