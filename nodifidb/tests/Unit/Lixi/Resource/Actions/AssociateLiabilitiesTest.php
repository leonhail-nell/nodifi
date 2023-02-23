<?php

namespace Tests\Unit\Lixi\Resource\Actions;

use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Person;
use App\Nodifi\Lixi\Actions\AssociateLiabilities;
use App\Nodifi\Lixi\LixiPackage;
use App\Nodifi\Lixi\LixiTraveler;
use Tests\Concerns\InvokesActions;
use Tests\TenantedTestCase;

/**
 * @group Lixi
 * @group Lixi-Action
 */
class AssociateLiabilitiesTest extends TenantedTestCase
{
    use InvokesActions;

    /** @test */
    public function it_associates_liabilities_with_an_application()
    {
        $traveler = LixiTraveler::make()->setApplication(
            factory(Application::class)->create()
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-2521439')));

        $traveler->setFamResource(
            'Family_5163091',
            /** @var \App\Models\Application\Person $person */
            ($personOne = factory(Person::class)->create())->getKey()
        );

        $traveler->setFamResource(
            'Family_5163092',
            /** @var \App\Models\Application\Person $person */
            ($personTwo = factory(Person::class)->create())->getKey()
        );

        $this->invokeAction(AssociateLiabilities::class, $traveler);

        $this->assertTrue($traveler->getApplication()->liabilities()->where([
            'kind_id' => '13-3',
            'to_be_paid_out' => 'No',
            'credit_limit' => 6000.00,
            'financial_institution' => null,
            'other_institution' => null,
        ])->whereHas('people', fn ($q) => $q->where([
            'liabilityable_id' => $personOne->getKey(),
        ]))->whereHas('people', fn ($q) => $q->where([
            'liabilityable_id' => $personTwo->getKey(),
        ]))->exists());

        $this->assertTrue($traveler->getApplication()->liabilities()->where([
            'kind_id' => '13-7',
            'to_be_paid_out' => 'No',
            'credit_limit' => 2000.00,
            'financial_institution' => null,
            'other_institution' => null,
        ])->whereHas('people', fn ($q) => $q->where([
            'liabilityable_id' => $personOne->getKey(),
        ]))->whereHas('people', fn ($q) => $q->where([
            'liabilityable_id' => $personTwo->getKey(),
        ]))->exists());

        $this->assertTrue($traveler->getApplication()->liabilities()->where([
            'kind_id' => '13-9',
            'to_be_paid_out' => 'No',
            'amount_financed' => 30000.00,
            'financial_institution' => null,
            'other_institution' => null,
        ])->whereHas('people', fn ($q) => $q->where([
            'liabilityable_id' => $personOne->getKey(),
        ]))->whereHas('people', fn ($q) => $q->where([
            'liabilityable_id' => $personTwo->getKey(),
        ]))->exists());

        $this->assertTrue($traveler->getApplication()->liabilities()->where([
            'kind_id' => '13-24',
            'to_be_paid_out' => 'No',
            'amount_financed' => 20000.00,
            'financial_institution' => null,
            'other_institution' => null,
        ])->whereHas('people', fn ($q) => $q->where([
            'liabilityable_id' => $personOne->getKey(),
        ]))->whereHas('people', fn ($q) => $q->where([
            'liabilityable_id' => $personTwo->getKey(),
        ]))->exists());

        $this->assertTrue($traveler->getApplication()->liabilities()->where([
            'kind_id' => '13-11',
            'to_be_paid_out' => 'No',
            'amount_financed' => 45000.00,
            'financial_institution' => null,
            'other_institution' => null,
        ])->whereHas('people', fn ($q) => $q->where([
            'liabilityable_id' => $personOne->getKey(),
        ]))->whereHas('people', fn ($q) => $q->where([
            'liabilityable_id' => $personTwo->getKey(),
        ]))->exists());

        $this->assertTrue($traveler->getApplication()->liabilities()->where([
            'kind_id' => '13-5',
            'to_be_paid_out' => 'No',
            'credit_limit' => 500000.00,
            'financial_institution' => null,
            'other_institution' => null,
        ])->whereHas('people', fn ($q) => $q->where([
            'liabilityable_id' => $personOne->getKey(),
        ]))->whereHas('people', fn ($q) => $q->where([
            'liabilityable_id' => $personTwo->getKey(),
        ]))->exists());

        $this->assertTrue($traveler->getApplication()->liabilities()->where([
            'kind_id' => '13-24',
            'amount_financed' => 150000.00,
        ])->doesntExist());

        $this->assertTrue($traveler->getApplication()->liabilities()->where([
            'kind_id' => '13-24',
            'amount_financed' => 600000.00,
        ])->doesntExist());

        $this->assertSame(6, $personOne->expenses()->count());
        $this->assertSame(6, $personTwo->expenses()->count());
    }

    /** @test */
    public function it_does_not_associate_mortgage_liabilities()
    {
        $traveler = LixiTraveler::make()->setApplication(
            factory(Application::class)->create()
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-3f2553ca-5ee8-4ea1-aa31-0d62b3d1bb05-mortgage-liability')));

        $traveler->setFamResource(
            'Family_5163101',
            /** @var \App\Models\Application\Person $person */
            ($person = factory(Person::class)->create())->getKey()
        );

        $this->invokeAction(AssociateLiabilities::class, $traveler);

        $this->assertSame(2, $traveler->getApplication()->liabilities()->count());
        $this->assertSame(2, $person->liabilities()->count());
    }

    /** @test */
    public function it_associates_other_liability_types()
    {
        $traveler = LixiTraveler::make()->setApplication(
            factory(Application::class)->create()
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-3f2553ca-5ee8-4ea1-aa31-0d62b3d1bb05-mortgage-liability')));

        $traveler->setFamResource(
            'Family_5163101',
            /** @var \App\Models\Application\Person $person */
            ($person = factory(Person::class)->create())->getKey()
        );

        $this->invokeAction(AssociateLiabilities::class, $traveler);

        $this->assertTrue(
            $person->liabilities()->where([
                'kind_id' => '13-23',
            ])->exists()
        );
    }

    /** @test */
    public function it_correctly_associates_company_liabilities()
    {
        $traveler = LixiTraveler::make()->setApplication(
            factory(Application::class)->create()
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-company-asset-association')));

        $traveler->setFamResource(
            'Family_300624',
            /** @var \App\Models\Application\Business $business */
            ($business = factory(Business::class)->create())->getKey()
        );

        $traveler->setFamResource(
            'Family_7635048',
            /** @var \App\Models\Application\Person $person1 */
            ($person1 = factory(Person::class)->create())->getKey()
        );

        $traveler->setFamResource(
            'Family_7642234',
            /** @var \App\Models\Application\Person $person2 */
            ($person2 = factory(Person::class)->create())->getKey()
        );

        $this->invokeAction(AssociateLiabilities::class, $traveler);

        $this->assertTrue(
            $business->liabilities()->where([
                'kind_id' => '13-9',
                'amount_financed' => 30000.00,
                'amount_owing' => 25000.00,
            ])->whereHas('expenses', fn ($query) => $query->where([
                'kind_id' => '11-18',
                'payment_amount' => 500.00,
                'payment_frequency' => 'Monthly',
            ]))->exists()
        );

        $this->assertTrue(
            $person1->liabilities()->where([
                'kind_id' => '13-9',
                'amount_financed' => 30000.00,
                'amount_owing' => 25000.00,
            ])->has('expenses')->doesntExist()
        );

        $this->assertTrue(
            $person2->liabilities()->where([
                'kind_id' => '13-9',
                'amount_financed' => 30000.00,
                'amount_owing' => 25000.00,
            ])->has('expenses')->doesntExist()
        );
    }

    /** @test */
    public function it_does_not_associate_liabilities_without_kind()
    {
        $traveler = LixiTraveler::make()->setApplication(
            /** @var \App\Models\Application\Application $application */
            $application = factory(Application::class)->create()
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-2521439-liability-no-kind')));

        $traveler->setFamResource(
            'Family_5163091',
            factory(Person::class)->create()->getKey()
        );

        $traveler->setFamResource(
            'Family_5163092',
            factory(Person::class)->create()->getKey()
        );

        $this->invokeAction(AssociateLiabilities::class, $traveler);

        $this->assertTrue(
            $application->liabilities()->where([
                'amount_financed' => 6000.00,
                'amount_owing' => 4000.00,
            ])->doesntExist()
        );
    }
}
