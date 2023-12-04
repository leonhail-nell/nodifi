<?php

declare(strict_types=1);

namespace Tests\Browser;

use App\Models\Application\Application;
use App\User;
use Laravel\Dusk\Browser;
use Tests\Browser\Components\ApplicationActions;
use Tests\Browser\Pages\ApplicationPeoplePage;
use Tests\Browser\Pages\ApplicationRolesPage;
use Tests\TenantedDuskTestCase;

/**
 * @group Browser
 */
class SubmitApplicationTest extends TenantedDuskTestCase
{
    /**
     * @test
     */
    public function it_does_not_show_submit_to_hub_and_submit_to_lender_buttons_for_users(): void
    {
        $user = $this->resolveActor('user');
        $application = Application::factory()->consumerJoint()->targetAssister()->create();

        $this->browse(function (Browser $browser) use ($user, $application) {
            $browser
                ->loginAs($user)
                ->visit(new ApplicationPeoplePage($application))
                ->within(new ApplicationActions, fn (Browser $browser) => $browser
                    ->assertSubmitToHubNotVisible()
                    ->assertSubmitToLenderNotVisible());
        });
    }

    /**
     * @test
     */
    public function it_does_not_show_submit_to_hub_and_submit_to_lender_buttons_for_commercial(): void
    {
        $user = $this->resolveActor('user');
        $application = Application::factory()->commercialIndividual()->targetLender()->create();

        $this->browse(function (Browser $browser) use ($user, $application) {
            $browser
                ->loginAs($user)
                ->visit(new ApplicationRolesPage($application))
                ->within(new ApplicationActions, fn (Browser $browser) => $browser
                    ->assertSubmitToHubNotVisible()
                    ->assertSubmitToLenderNotVisible());
        });
    }

    /**
     * @test
     */
    public function it_does_not_show_submit_to_lender_button_if_user_is_assister(): void
    {
        User::factory()->assister()->withDefaultGroup()->create([
            'username' => 'testing.assister',
        ]);

        $user = $this->resolveActor('assister');
        $application = Application::factory()->consumerJoint()->targetAssister()->review()->create();

        $this->browse(function (Browser $browser) use ($user, $application) {
            $browser
                ->loginAs($user)
                ->visit(new ApplicationPeoplePage($application))
                ->within(new ApplicationActions, fn (Browser $browser) => $browser
                    ->assertSubmitToHubNotVisible()
                    ->assertSubmitToLenderNotVisible());
        });
    }
}
