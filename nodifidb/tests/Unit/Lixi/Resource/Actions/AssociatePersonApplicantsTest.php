<?php

namespace Tests\Unit\Lixi\Resource\Actions;

use App\Nodifi\Lixi\Actions\AssociatePersonApplicants;
use App\Nodifi\Lixi\LixiPackage;
use App\Nodifi\Lixi\LixiTraveler;
use Illuminate\Database\Eloquent\Builder;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

/**
 * @group Lixi
 * @group Lixi-Action
 */
class AssociatePersonApplicantsTest extends TenantedTestCase
{
    /** @test */
    public function it_associates_person_applicants()
    {
        $traveler = LixiTraveler::make()->setApplication(
            FactoryHelpers::factory('applications')->create()
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-2521440')));

        AssociatePersonApplicants::make($traveler)->execute();

        $this->assertTrue($traveler->getApplication()->people()->where([
            'kind_id' => '4-2',
            'first_name' => 'Kick',
            'last_name' => 'Butt',
            'marital_status' => 'Single',
            'date_of_birth' => '1991-08-10',
            'number_of_dependants' => 2,
            'age_of_dependants' => '7,6',
            'mobile_phone' => '0419845874',
            'email' => 'elliot.bloem+2@nodifi.com.au',
            'gender' => 'Other',
        ])->whereHas('parentParts', fn (Builder $q) => $q->where('kind_id', '3-2'))->exists());
    }
}
