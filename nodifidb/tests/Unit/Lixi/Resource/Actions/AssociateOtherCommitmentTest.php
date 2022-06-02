<?php

namespace Tests\Unit\Lixi\Resource\Actions;

use App\Nodifi\Lixi\Actions\AssociateOtherCommitments;
use App\Nodifi\Lixi\LixiPackage;
use App\Nodifi\Lixi\LixiTraveler;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

/**
 * @group Lixi
 * @group Lixi-Action
 */
class AssociateOtherCommitmentTest extends TenantedTestCase
{
    /** @test */
    public function it_associates_other_commitments_with_an_application()
    {
        $traveler = LixiTraveler::make()->setApplication(
            FactoryHelpers::factory('applications')->create()
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-2521440')));

        AssociateOtherCommitments::make($traveler)->execute();

        $this->assertSame(1, $traveler->getApplication()->expenses()->where([
            'kind_id' => '11-16',
            'payment_frequency' => 'Monthly',
            'payment_amount' => 50.00,
        ])->count());
    }

    /** @test */
    public function it_associates_other_commitments_with_an_applicant()
    {
        $traveler = LixiTraveler::make()->setApplication(
            $application = FactoryHelpers::factory('applications')->create()
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-2521440')));

        $traveler->setFamResource(
            'Family_5163095',
            ($person = $application->people()->save(FactoryHelpers::factory('people')->make()))->getKey()
        );

        AssociateOtherCommitments::make($traveler)->execute();

        $this->assertSame(1, $person->expenses()->where([
            'kind_id' => '11-16',
            'payment_frequency' => 'Monthly',
            'payment_amount' => 50.00,
        ])->whereHas('people', fn ($q) => $q->where('id', $person->getKey()))->count());
    }
}
