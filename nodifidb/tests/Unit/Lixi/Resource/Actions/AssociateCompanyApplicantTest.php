<?php

namespace Tests\Unit\Lixi\Resource\Actions;

use App\Nodifi\Lixi\Actions\AssociateCompanyApplicants;
use App\Nodifi\Lixi\LixiPackage;
use App\Nodifi\Lixi\LixiTraveler;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

/**
 * @group Lixi
 * @group Lixi-Action
 */
class AssociateCompanyApplicantTest extends TenantedTestCase
{
    /** @test */
    public function it_associates_company_applicants()
    {
        $traveler = LixiTraveler::make()->setApplication(
            $application = FactoryHelpers::factory('applications')->state('with-loan')->create()
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-company-asset-association')));

        $traveler->setFamResource(
            'Address_7645994',
            $address = $application->addresses()->save(FactoryHelpers::factory('addresses')->make())->getKey()
        );

        AssociateCompanyApplicants::make($traveler)->execute();

        $this->assertTrue($application->businesses()->where([
            'kind_id' => '5-2',
            'business_legal_name' => 'Nodifi',
            'abn_number' => '19619419028',
            'business_phone_number' => '1300769416',
            'registered_business_name' => 'Nodifi',
        ])->whereHas('addresses', fn ($query) => $query->where('address_id', $address))->exists());
    }
}
