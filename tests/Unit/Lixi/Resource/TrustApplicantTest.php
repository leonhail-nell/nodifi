<?php

namespace Tests\Unit\Lixi\Resource;

use App\Nodifi\Lixi\Resources\Package\Content\Application\TrustApplicant;
use Tests\TestCase;

/**
 * @group Lixi
 * @group Lixi-Resource
 */
class TrustApplicantTest extends TestCase
{
    /** @test */
    public function it_identifies_trust_applicant_contact_first_name()
    {
        $applicant = new TrustApplicant([
            'Contact' => [
                'ContactPerson' => [
                    '@FirstName' => 'Testy',
                ],
            ],
        ]);

        $this->assertSame('Testy', $applicant->contactFirstName());
    }

    /** @test */
    public function it_identifies_trust_applicant_contact_last_name()
    {
        $applicant = new TrustApplicant([
            'Contact' => [
                'ContactPerson' => [
                    '@Surname' => 'Test',
                ],
            ],
        ]);

        $this->assertSame('Test', $applicant->contactLastName());
    }

    /** @test */
    public function it_identifies_trust_applicant_contact_email()
    {
        $applicant = new TrustApplicant([
            'Contact' => [
                '@Email' => 'trust.applicant@nodifi.test',
            ],
        ]);

        $this->assertSame('trust.applicant@nodifi.test', $applicant->contactEmail());
    }

    /** @test */
    public function it_identifies_trust_applicant_contact_mobile()
    {
        $applicant = new TrustApplicant([
            'Contact' => [
                'OfficeMobile' => [
                    '@Number' => '0498 765 432',
                ],
            ],
        ]);

        $this->assertSame('0498765432', $applicant->contactMobile());
    }

    /** @test */
    public function it_identifies_trust_applicant_contact_office()
    {
        $applicant = new TrustApplicant([
            'Contact' => [
                'OfficePhone' => [
                    '@Number' => '08 8123 4567',
                ],
            ],
        ]);

        $this->assertSame('0881234567', $applicant->contactOffice());
    }

    /** @test */
    public function it_identifies_trust_applicant_contact_other()
    {
        $applicant = new TrustApplicant([
            'Contact' => [
                'OfficePhone' => [
                    '@Number' => '08 8123 4567',
                ],
            ],
        ]);

        $this->assertSame('0881234567', $applicant->contactOther());
    }

    /** @test */
    public function it_identifies_trust_applicant_contact_home()
    {
        $applicant = new TrustApplicant();

        $this->assertNull($applicant->contactHome());
    }

    /** @test */
    public function it_identifies_as_business_applicant()
    {
        $this->assertTrue((new TrustApplicant)->isBusiness());
    }
}
