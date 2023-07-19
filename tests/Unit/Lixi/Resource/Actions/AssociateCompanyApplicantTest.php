<?php

namespace Tests\Unit\Lixi\Resource\Actions;

use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Lixi\Actions\AssociateCompanyApplicants;
use App\Nodifi\Lixi\LixiPackage;
use App\Nodifi\Lixi\LixiTraveler;
use Tests\Concerns\InvokesActions;
use Tests\TenantedTestCase;

/**
 * @group Lixi
 * @group Lixi-Action
 */
class AssociateCompanyApplicantTest extends TenantedTestCase
{
    use InvokesActions;

    /** @test */
    public function it_associates_company_applicants(): void
    {
        $traveler = LixiTraveler::make()->setApplication(
            /** @var \App\Models\Application\Application */
            $application = Application::factory()->withLoan()->create()
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-company-asset-association')));

        $traveler->setFamResource(
            'Address_7645994',
            $address = $application->addresses()->save(Address::factory()->make())->getKey()
        );

        $this->invokeAction(AssociateCompanyApplicants::class, $traveler);

        $this->assertTrue(
            $application->businesses()->where([
                'kind_id' => '5-2',
                'business_legal_name' => 'Nodifi',
                'abn_number' => '19619419028',
                'business_phone_number' => '1300769416',
                'registered_business_name' => 'Nodifi',
            ])
                ->whereHas('addresses', fn ($query) => $query->where('address_id', $address))
                ->whereHas('parentParts', fn ($query) => $query->where([
                    'application_id' => $application->id,
                    'kind_id' => Kinds\Part::applicant()->value,
                    'priority' => 1,
                    'parent_partable_id' => $application->loan->id,
                    'parent_partable_type' => 'loans',
                    'child_partable_type' => 'businesses',
                ])->whereNotNull('child_partable_id'))
                ->exists()
        );
    }

    /** @test */
    public function it_correctly_associates_company_contacts_and_directors()
    {
        $traveler = LixiTraveler::make()->setApplication(
            /** @var \App\Models\Application\Application */
            $application = Application::factory()->withLoan()->create()
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-company-related-people-with-directors')));

        $traveler->setFamResource(
            'Address_11838993',
            $application->addresses()->save(Address::factory()->make())->getKey()
        );

        $this->invokeAction(AssociateCompanyApplicants::class, $traveler);

        $this->assertSame(2, $application->people()->count());

        $this->assertTrue(Person::whereHas('parentParts', function ($query) {
            $query->where('kind_id', Kinds\Part::director()->value);
        })->where([
            'kind_id' => Kinds\Person::individual(),
            'first_name' => 'First',
            'last_name' => 'Person',
            'mobile_phone' => '0498765432',
            'other_phone' => null,
            'email' => 'first.person@nodifi.test',
        ])->exists());

        $this->assertTrue(Person::whereHas('parentParts', function ($query) {
            $query->where('kind_id', Kinds\Part::director()->value);
        })->where([
            'kind_id' => Kinds\Person::individual(),
            'first_name' => 'Second',
            'last_name' => 'Person',
            'mobile_phone' => '0498765431',
            'other_phone' => null,
            'email' => 'second.person@nodifi.test',
        ])->exists());
    }
}
