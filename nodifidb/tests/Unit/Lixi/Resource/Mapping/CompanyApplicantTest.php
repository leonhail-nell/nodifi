<?php

namespace Tests\Unit\Lixi\Resource\Mapping;

use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant;
use Tests\Unit\Lixi\Resource\MappingTest;

/**
 * @group Lixi
 * @group Lixi-Mapping
 */
class CompanyApplicantTest extends MappingTest
{
    /** @test */
    public function it_correctly_maps_a_company_applicant()
    {
        $applicant = new CompanyApplicant($this->fixture('company-applicant'));

        $this->assertSame([
            'abn_number' => '123456789',
            'registered_business_name' => 'Company 1',
            'business_legal_name' => 'Company 1 Pty Ltd',
            'date_registered_abn' => '2021-12-05',
            'business_phone_number' => '61400000000',
        ], $applicant->toNodifi());
    }
}
