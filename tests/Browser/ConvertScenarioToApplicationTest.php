<?php

declare(strict_types=1);

namespace Tests\Browser;

use App\Enums\YesNo;
use App\Models\Application\Application;
use Laravel\Dusk\Browser;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Tests\Browser\Pages\ConvertScenarioPage;
use Tests\Browser\Pages\ListDraftsPage;
use Tests\Browser\Pages\ListScenariosPage;
use Tests\TenantedDuskTestCase;

#[Group('Browser')]
class ConvertScenarioToApplicationTest extends TenantedDuskTestCase
{
    #[Test]
    public function it_can_convert_a_consumer_scenario_to_an_application(): void
    {
        $this->resolveActor('admin')->userSetting()->update([
            'can_select_scenario' => 1,
        ]);

        $scenario = Application::factory()->withOwner()->scenario()->create();
        $scenario->leads->first()->update([
            'name' => 'Test Scenario',
            'finance_for_business_purposes' => YesNo::No->value,
        ]);
        $scenario->update([
            'stage' => null,
            'status' => null,
        ]);

        $this->browse(function (Browser $browser) use ($scenario) {
            $browser
                ->loginAs($this->resolveActor('admin'))
                ->visit(new ListScenariosPage())
                ->pause(50000)
                ->clickConvertScenario($scenario->guid)
                ->on(new ConvertScenarioPage($scenario))
                ->clickConvert()
                ->assertSee('Please enter a first name.')
                ->assertSee('Please enter a last name.')
                ->assertSee('Please enter an email address.')
                ->assertSee('Please enter a mobile number.')
                ->fillApplicationType('Joint')
                ->fillFirstName('Barney')
                ->fillLastName('Rubble')
                ->fillEmail('notAnEmail')
                ->fillMobile('notAnEmail')
                ->clickConvert()
                ->assertSee('Please enter a valid email address.')
                ->assertSee('Please enter a valid mobile number.')
                ->assertDontSee('Please enter a first name.')
                ->assertDontSee('Please enter a last name.')
                ->fillApplicationType('Individual')
                ->fillEmail('barney@rubble.test')
                ->fillMobile('0400 000 000')
                ->clickConvert()
                ->waitForInertia()
                ->on(new ListDraftsPage())
                ->waitForTransition()
                ->assertSee('Scenario "Test Scenario" Converted to Application')
                ->assertSee('Barney Rubble')
                ->assertSee('CO-PILOT');
        });
    }

    #[Test]
    public function it_can_convert_a_commercial_scenario_to_an_application(): void
    {
        $this->resolveActor('admin')->userSetting()->update([
            'can_select_scenario' => 1,
        ]);

        $scenario = Application::factory()->withOwner()->scenario()->create();
        $scenario->leads->first()->update([
            'name' => 'Test Scenario',
            'finance_for_business_purposes' => YesNo::Yes->value,
        ]);
        $scenario->update([
            'stage' => null,
            'status' => null,
        ]);

        $this->browse(function (Browser $browser) use ($scenario) {
            $browser
                ->loginAs($this->resolveActor('admin'))
                ->visit(new ListScenariosPage())
                ->clickConvertScenario($scenario->guid)
                ->on(new ConvertScenarioPage($scenario))
                ->clickConvert()
                ->assertSee('Person Type')
                ->assertSee('Please enter a first name.')
                ->assertSee('Please enter a last name.')
                ->assertSee('Please enter an email address.')
                ->assertSee('Please enter a mobile number.')
                ->fillApplicationType('Sole Trader')
                ->fillFirstName('Barney')
                ->fillLastName('Rubble')
                ->fillEmail('notAnEmail')
                ->fillMobile('notAnEmail')
                ->clickConvert()
                ->assertDontSee('Person Type')
                ->assertSee('Please enter a valid email address.')
                ->assertSee('Please enter a valid mobile number.')
                ->assertDontSee('Please enter a first name.')
                ->assertDontSee('Please enter a last name.')
                ->fillApplicationType('Company')
                ->assertSee('Person Type')
                ->fillEmail('barney@rubble.test')
                ->fillMobile('0400 000 000')
                ->fillPersonType('Beneficial Owner')
                ->clickConvert()
                ->waitForInertia()
                ->on(new ListDraftsPage())
                ->waitForTransition()
                ->assertSee('Scenario "Test Scenario" Converted to Application')
                ->assertSee('CO-PILOT');
        });
    }
}
