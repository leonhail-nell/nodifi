<?php

namespace Tests\Browser;

use App\Models\Application\Application;
use Laravel\Dusk\Browser;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Tests\Browser\Pages\ListSubmissionsPage;
use Tests\Browser\Pages\WithdrawApplicationPage;
use Tests\TenantedDuskTestCase;

#[Group('Browser')]
class WithdrawApplicationTest extends TenantedDuskTestCase
{
    #[Test]
    public function it_withdraws_an_application(): void
    {
        $application = Application::factory()
            ->consumerNonBorrowingSpouse()
            ->submitted()
            ->targetAssister()
            ->withActiveAssisterSubmissions()
            ->withOwner()
            ->withLoan()
            ->create();

        $this->browse(function (Browser $browser) use ($application) {
            $browser
                ->loginAs($this->resolveActor('admin'))
                ->visit(new ListSubmissionsPage())
                ->clickActionOnApplication($application->guid, 'Withdraw')
                ->waitForInertia()
                ->on(new WithdrawApplicationPage($application))
                ->clickWithdraw()
                ->assertSee('Please enter a withdrawal message.')
                ->fillMessage('I want to withdraw for some reason.')
                ->clickWithdraw()
                ->waitForInertia()
                ->on(new ListSubmissionsPage())
                ->waitForTransition()
                ->assertSee(sprintf('A request to withdraw application %s has been sent to the referral hub.', $application->applicationName()));
        });
    }
}
