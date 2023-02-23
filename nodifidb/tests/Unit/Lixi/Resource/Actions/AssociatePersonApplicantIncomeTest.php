<?php

namespace Tests\Unit\Lixi\Resource\Actions;

use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Nodifi\Lixi\Actions\AssociatePersonApplicantIncome;
use App\Nodifi\Lixi\LixiPackage;
use App\Nodifi\Lixi\LixiTraveler;
use Tests\Concerns\InvokesActions;
use Tests\TenantedTestCase;

/**
 * @group Lixi
 * @group Services
 */
class AssociatePersonApplicantIncomeTest extends TenantedTestCase
{
    use InvokesActions;

    /** @test */
    public function it_associates_the_payg_employer_details()
    {
        $traveler = LixiTraveler::make()->setApplication(
            $application = factory(Application::class)->create()
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-2521440')));

        $traveler->setFamResource(
            'Address_6460336',
            ($address = $application->addresses()->save(factory(Address::class)->make()))->getKey()
        );

        $this->invokeAction(AssociatePersonApplicantIncome::class, $traveler);

        $this->assertTrue(
            $application->incomes()->where([
                'address_id' => $address->getKey(),
                'employment_contact_phone' => '0400000111',
                'employer_name' => 'Nodifi Pty Ltd',
                'employment_contact_person' => 'Jordan Mutton',
            ])->exists()
        );
    }

    /** @test */
    public function it_associates_the_self_employed_address()
    {
        $traveler = LixiTraveler::make()->setApplication(
            $application = factory(Application::class)->create()
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-2521440')));

        $traveler->setFamResource(
            'Address_6460337',
            $application->addresses()->save(factory(Address::class)->make())->getKey()
        );

        $this->invokeAction(AssociatePersonApplicantIncome::class, $traveler);

        $this->assertTrue(
            $application->incomes()->where([
                // address_id is null because the standard address object is invalid
                'address_id' => null,
                'business_name' => 'Kick Butt Enterprises Pty Ltd',
                'abn' => '82608769409',
                'contact_person_direct_mobile' => '0400000000',
                'nature_of_business' => 'Kick Butt Enterprises Pty Ltd',
            ])->exists()
        );
    }

    /** @test */
    public function it_does_not_associate_income_with_no_kind()
    {
        $traveler = LixiTraveler::make()->setApplication(
            $application = factory(Application::class)->create()
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-2521457-no-income-kind')));

        $traveler->setFamResource(
            'Family_5163105',
            ($person = $application->people()->save(factory(Person::class)->make()))->getKey()
        );

        $this->invokeAction(AssociatePersonApplicantIncome::class, $traveler);

        $this->assertSame(0, $person->incomes()->count());
    }
}
