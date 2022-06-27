<?php

namespace Tests\Unit\Lixi\Resource\Actions;

use App\Nodifi\Lixi\Actions\AssociateLiabilities;
use App\Nodifi\Lixi\LixiPackage;
use App\Nodifi\Lixi\LixiTraveler;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

/**
 * @group Lixi
 * @group Lixi-Action
 */
class AssociateLiabilitiesTest extends TenantedTestCase
{
    /** @test */
    public function it_associates_liabilities_with_an_application()
    {
        $traveler = LixiTraveler::make()->setApplication(
            FactoryHelpers::factory('applications')->create()
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-2521440')));

        $traveler->setFamResource(
            'Family_5163095',
            /** @var \App\Models\Application\Person $person */
            ($person = FactoryHelpers::factory('people')->create())->getKey()
        );

        AssociateLiabilities::make($traveler)->execute();

        $this->assertTrue($traveler->getApplication()->liabilities()->where([
            'kind_id' => '13-24',
            'to_be_paid_out' => 'No',
            'amount_financed' => 1800000.00,
            'financial_institution' => null,
            'other_institution' => 'Bluestone',
        ])->whereHas('people', fn ($q) => $q->where([
            'liabilityable_id' => $person->getKey(),
        ]))->exists());

        $this->assertTrue($traveler->getApplication()->liabilities()->where([
            'kind_id' => '13-24',
            'to_be_paid_out' => 'No',
            'amount_financed' => 500000.00,
            'financial_institution' => null,
            'other_institution' => 'ANZ Australia',
        ])->whereHas('people', fn ($q) => $q->where([
            'liabilityable_id' => $person->getKey(),
        ]))->exists());

        $this->assertSame(2, $person->expenses()->count());
    }

    /** @test */
    public function it_does_not_associate_mortgage_liabilities()
    {
        $traveler = LixiTraveler::make()->setApplication(
            FactoryHelpers::factory('applications')->create()
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-3f2553ca-5ee8-4ea1-aa31-0d62b3d1bb05-mortgage-liability')));

        $traveler->setFamResource(
            'Family_5163101',
            /** @var \App\Models\Application\Person $person */
            ($person = FactoryHelpers::factory('people')->create())->getKey()
        );

        AssociateLiabilities::make($traveler)->execute();

        $this->assertSame(2, $traveler->getApplication()->liabilities()->count());
    }
}
