<?php

declare(strict_types=1);

namespace Tests\Browser;

use App\Enums\Scenarios\ScenarioType;
use App\Models\Application\Group;
use Laravel\Dusk\Browser;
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
        $user = $this->resolveActor('user');
        $user->userSetting()->update([
            'can_select_app_owner_own' => 1,
            'can_select_scenario' => 1,
        ]);
        $secondGroup = Group::factory()->create([
            'name' => 'Second Group',
            'slug' => 'Second Group',
        ]);
        $user->groups()->save($secondGroup);

        $this->browse(function (Browser $browser) use ($secondGroup, $user) {
            $browser
                ->loginAs($user)
                ->visit(new CreateScenarioPage)
                ->waitForTransition()
                ->assertSee('New Scenario')
                ->assertSee('Application Owner')
                ->assertSee('Owner')
                ->assertSee('Me')
                ->assertSee('Other User')
                ->assertSee('Group')
                ->assertSee('Select Group')
                ->assertSee('Scenario Type')
                ->assertSee('Scenario Type')
                ->assertSee('Consumer')
                ->assertSee('Commercial')
                ->selectGroup($secondGroup->name)
                ->assertSee($secondGroup->name)
                ->selectScenarioType(ScenarioType::Commercial)
                ->waitUntilMissing('@next-step .p-disabled', 2)
                ->scrollIntoView('@next-step')
                ->waitForTransition()
                ->click('@next-step')
                ->waitForTransition()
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
        $otherUser = $user->factory()->active()->create([
            'first_name' => 'Other user',
            'last_name' => 'Other user',
            'username' => 'Other user',
        ]);
        $secondGroup = Group::factory()->create([
            'name' => 'Second Group',
            'slug' => 'Second Group',
        ]);
        $user->groups()->save($secondGroup);
        $otherUser->groups()->save($secondGroup);

        $this->browse(function (Browser $browser) use ($user, $secondGroup, $otherUser) {
            $browser
                ->loginAs($user)
                ->visit(new CreateScenarioPage)
                ->assertSee('New Scenario')
                ->assertSee('Application Owner')
                ->assertSee('Owner')
                ->assertSee('Me')
                ->assertSee('Other User')
                ->assertSee('Group')
                ->assertSee('Select Group')
                ->assertSee('Scenario Type')
                ->assertSee('Scenario Type')
                ->assertSee('Consumer')
                ->assertSee('Commercial')
                ->click('@other-assignment')
                ->assertSee('Other User')
                ->assertSee('Select User')
                ->selectGroup($secondGroup->name)
                ->assertSee($secondGroup->name)
                ->selectUser($otherUser->username)
                ->assertSee($otherUser->username)
                ->selectScenarioType(ScenarioType::Consumer)
                ->waitUntilMissing('@next-step .p-disabled', 2)
                ->scrollIntoView('@next-step')
                ->waitForTransition()
                ->click('@next-step')
                ->waitForTransition()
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
