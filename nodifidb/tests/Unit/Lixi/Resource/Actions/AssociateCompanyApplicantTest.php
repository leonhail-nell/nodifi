<?php

namespace Tests\Unit\Lixi\Resource\Actions;

use App\Models\Application\Address;
use App\Models\Application\Application;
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
    public function it_associates_company_applicants()
    {
        $traveler = LixiTraveler::make()->setApplication(
            $application = factory(Application::class)->state('with-loan')->create()
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-company-asset-association')));

        $traveler->setFamResource(
            'Address_7645994',
            $address = $application->addresses()->save(factory(Address::class)->make())->getKey()
        );

        $this->invokeAction(AssociateCompanyApplicants::class, $traveler);

        $this->assertTrue($application->businesses()->where([
            'kind_id' => '5-2',
            'business_legal_name' => 'Nodifi',
            'abn_number' => '19619419028',
            'business_phone_number' => '1300769416',
            'registered_business_name' => 'Nodifi',
        ])->whereHas('addresses', fn ($query) => $query->where('address_id', $address))->exists());
    }
}
