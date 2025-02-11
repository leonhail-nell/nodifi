<?php

namespace Tests\Browser;

use App\Models\Application\Application;
use Laravel\Dusk\Browser;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Tests\Browser\Pages\ListLostPage;
use Tests\Browser\Pages\ListSettledPage;
use Tests\Browser\Pages\ListSubmissionsPage;
use Tests\TenantedDuskTestCase;

#[Group('Browser')]
class CloseApplicationTest extends TenantedDuskTestCase
{
    #[Test]
    public function it_closes_applications(): void
    {
        $application1 = Application::factory()
            ->consumerNonBorrowingSpouse()
            ->submitted()
            ->targetAssister()
            ->withActiveAssisterSubmissions()
            ->withOwner()
            ->withLoan()
            ->create();

        $application2 = Application::factory()
            ->commercialPartnership()
            ->submitted()
            ->targetAssister()
            ->withActiveAssisterSubmissions()
            ->withOwner()
            ->withLoan()
            ->create();

        $this->browse(function (Browser $browser) use ($application1, $application2) {
            $browser
                ->loginAs($this->resolveActor('admin'))
                ->visit(new ListSubmissionsPage())
                ->clickActionOnApplication($application1->guid, 'Close as Won')
                ->waitForInertia()
                ->waitForTransition()
                ->assertSee(sprintf('Application %s Closed', $application1->applicationName()))
                ->clickActionOnApplication($application2->guid, 'Close as Lost')
                ->waitForInertia()
                ->waitForTransition()
                ->assertSee(sprintf('Application %s Closed', $application2->applicationName()))
                ->visit(new ListSettledPage())
                ->assertSee($application1->applicationName())
                ->assertDontSee($application2->applicationName())
                ->visit(new ListLostPage())
                ->assertSee($application2->applicationName())
                ->assertDontSee($application1->applicationName());
        });
    }
}
