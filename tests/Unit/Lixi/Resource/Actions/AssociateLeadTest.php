<?php

namespace Tests\Unit\Lixi\Resource\Actions;

use App\Models\Application\Application;
use App\Nodifi\Enum\Kinds\Part;
use App\Nodifi\Lixi\Actions\AssociateLead;
use App\Nodifi\Lixi\LixiPackage;
use App\Nodifi\Lixi\LixiTraveler;
use Tests\Concerns\InvokesActions;
use Tests\TenantedTestCase;

/**
 * @group Lixi
 * @group Lixi-Action
 */
class AssociateLeadTest extends TenantedTestCase
{
    use InvokesActions;

    /** @test */
    public function it_associates_a_lead_with_an_application(): void
    {
        $traveler = LixiTraveler::make()->setApplication(
            Application::factory()->create()
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-2521439-tnf-company')));

        $this->invokeAction(AssociateLead::class, $traveler);

        $this->assertNotNull($traveler->getApplication()->lead);
    }

    /** @test */
    public function it_correctly_sets_person_part_when_application_is_company(): void
    {
        $traveler = LixiTraveler::make()->setApplication(
            Application::factory()->create()
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-2521439-tnf-company')));

        $this->invokeAction(AssociateLead::class, $traveler);

        $this->assertSame(Part::director()->value, $traveler->getApplication()->lead->person_1_part);
    }

    /** @test */
    public function it_correctly_sets_person_part_when_application_is_individual(): void
    {
        $traveler = LixiTraveler::make()->setApplication(
            Application::factory()->create()
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-2521440-tnf')));

        $this->invokeAction(AssociateLead::class, $traveler);

        $this->assertSame(Part::applicant()->value, $traveler->getApplication()->lead->person_1_part);
    }
}
