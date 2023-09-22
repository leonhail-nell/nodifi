<?php

declare(strict_types=1);

namespace Tests\Browser;

use App\Enums\Scenarios\ScenarioType;
use App\Models\Application\Group;
use Laravel\Dusk\Browser;
use Tests\Browser\Components\OwnerAssignmentModal;
use Tests\Browser\Pages\CreateScenarioPage;
use Tests\TenantedDuskTestCase;

/**
 * @group Browser
 */
class CreateScenarioTest extends TenantedDuskTestCase
{
    /**
     * @test
     */
    public function it_creates_commercial_scenario_for_registered_user(): void
    {
        $this->resolveActor('user')->userSetting()->update([
            'can_select_app_owner_own' => 1,
            'can_select_scenario' => 1,
        ]);

        $this->browse(function (Browser $browser) {
            $browser
                ->loginAs($this->resolveActor('user'))
                ->visit(new CreateScenarioPage)
                ->waitForTransition()
                ->selectScenarioType(ScenarioType::Commercial)
                ->doCommercialForm(
                    name: '',
                    abn: '',
                    gst: false,
                    description: '',
                    finances: '',
                    strengths: '',
                    concerns: '',
                    notes: '',
                )
                ->assertSee('Please enter a name for this scenario.')
                ->assertSee('Please enter a valid ABN.')
                ->assertSee('Please enter available finances for this scenario.')
                ->assertSee('Please enter a description for this scenario.')
                ->assertSee('Please enter strengths for this scenario.')
                ->assertSee('Please enter any concerns you have for this scenario.')
                ->assertSee('Please enter any additional information for this scenario.')
                ->doCommercialForm(
                    name: 'foo',
                    abn: '19 619 419 028',
                    gst: false,
                    description: 'bar',
                    finances: 'dolor',
                    strengths: 'baz',
                    concerns: 'lorem',
                    notes: 'ipsum',
                )
                ->waitForInertia()
                ->waitForTransition()
                ->assertSee('Your scenario has been created.');
        });
    }

    /**
     * @test
     */
    public function it_creates_consumer_scenario_for_group_app_manager(): void
    {
        $user = $this->resolveActor('group_app_manager');
        $user->userSetting()->update([
            'can_select_app_owner_own' => 1,
            'can_select_app_owner_others' => 1,
            'can_select_scenario' => 1,
        ]);
        $user->groups()->save(Group::factory()->create([
            'name' => 'Second Group',
        ]));

        $this->browse(function (Browser $browser) use ($user) {
            $browser
                ->loginAs($user)
                ->visit(new CreateScenarioPage)
                ->waitForTransition()
                ->selectScenarioType(ScenarioType::Consumer)
                ->waitForTransition()
                ->within(new OwnerAssignmentModal, fn (Browser $browser) => $browser
                    ->selectAnotherUser()
                    ->selectUser('testing.user')
                    ->assertGroupIsSelected('Testing Group')
                    ->selectMe()
                    ->selectGroup('Second Group')
                    ->confirm()
                )
                ->doConsumerForm(
                    name: '',
                    description: '',
                    strengths: '',
                    concerns: '',
                    notes: '',
                )
                ->assertSee('Please enter a name for this scenario.')
                ->assertSee('Please enter a description for this scenario.')
                ->assertSee('Please enter strengths for this scenario.')
                ->assertSee('Please enter any concerns you have for this scenario.')
                ->assertSee('Please enter any additional information for this scenario.')
                ->doConsumerForm(
                    name: 'foo',
                    description: 'bar',
                    strengths: 'baz',
                    concerns: 'lorem',
                    notes: 'ipsum',
                )
                ->waitForInertia()
                ->waitForTransition()
                ->assertSee('Your scenario has been created.');
        });
    }
}
