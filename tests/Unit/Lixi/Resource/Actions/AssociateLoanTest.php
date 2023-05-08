<?php

namespace Tests\Unit\Lixi\Resource\Actions;

use App\Models\Application\Application;
use App\Nodifi\Lixi\Actions\AssociateLoan;
use App\Nodifi\Lixi\LixiPackage;
use App\Nodifi\Lixi\LixiTraveler;
use Tests\Concerns\InvokesActions;
use Tests\TenantedTestCase;

/**
 * @group Lixi
 * @group Lixi-Action
 */
class AssociateLoanTest extends TenantedTestCase
{
    use InvokesActions;

    /** @test */
    public function it_associates_a_loan_with_an_application(): void
    {
        $traveler = LixiTraveler::make()->setApplication(
            Application::factory()->create()
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-2521440')));

        $this->invokeAction(AssociateLoan::class, $traveler);

        $this->assertNotNull($traveler->getApplication()->loan);
    }
}
