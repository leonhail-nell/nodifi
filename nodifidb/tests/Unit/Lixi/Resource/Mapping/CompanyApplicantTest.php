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
            'kind_id' => '5-2',
            'abn_number' => '123456789',
            'registered_business_name' => 'Company 1',
            'business_legal_name' => 'Company 1 Pty Ltd',
            'business_phone_number' => '61400000000',
        ], $applicant->toNodifi());
    }
}
