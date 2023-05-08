<?php

namespace Tests\Unit\Lixi\Resource;

use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant;
use Illuminate\Testing\Assert;
use Tests\TestCase;

/**
 * @group Lixi
 * @group Lixi-Resource
 */
class CompanyApplicantTest extends TestCase
{
    /** @test */
    public function it_identifies_net_monthly_income(): void
    {
        $applicant = new CompanyApplicant([
            'IncomePrior' => [
                '@StartDate' => '2018-07-01',
                '@EndDate' => '2019-06-30',
            ],
            'IncomeRecent' => [
                '@StartDate' => '2020-07-01',
                '@EndDate' => '2021-06-30',
            ],
            'IncomeYearToDate' => [
                '@StartDate' => '2021-07-01',
                '@EndDate' => null,
            ],
            'IncomePrevious' => [
                '@StartDate' => '2019-07-01',
                '@EndDate' => '2020-06-30',
            ],
        ]);

        Assert::assertArraySubset([
            [
                'start_date' => '2021-07-01',
                'end_date' => null,
            ],
            [
                'start_date' => '2020-07-01',
                'end_date' => '2021-06-30',
            ],
            [
                'start_date' => '2019-07-01',
                'end_date' => '2020-06-30',
            ],
            [
                'start_date' => '2018-07-01',
                'end_date' => '2019-06-30',
            ],
        ], $applicant->income()->values()->all());
    }

    /** @test */
    public function it_dedupes_company_applicant_income(): void
    {
        $applicant = new CompanyApplicant([
            'BusinessIncome' => [
                [
                    'start_date' => '2020-07-01',
                    'end_date' => '2021-06-30',
                ],
                [
                    'start_date' => '2021-07-01',
                    'end_date' => null,
                ],
            ],
            'IncomeYearToDate' => [
                'start_date' => '2021-07-01',
                'end_date' => null,
            ],
            'IncomeRecent' => [
                'start_date' => '2020-07-01',
                'end_date' => '2021-06-30',
            ],
        ]);

        $this->assertCount(2, $applicant->income());
        Assert::assertArraySubset([
            [
                'start_date' => '2021-07-01',
                'end_date' => null,
            ],
            [
                'start_date' => '2020-07-01',
                'end_date' => '2021-06-30',
            ],
        ], $applicant->income()->values()->all());
    }

    /** @test */
    public function it_identifies_company_applicant_contact_first_name()
    {
        $applicant = new CompanyApplicant([
            'Contact' => [
                'ContactPerson' => [
                    '@FirstName' => 'Testy',
                ],
            ],
        ]);

        $this->assertSame('Testy', $applicant->contactFirstName());
    }

    /** @test */
    public function it_identifies_company_applicant_contact_last_name()
    {
        $applicant = new CompanyApplicant([
            'Contact' => [
                'ContactPerson' => [
                    '@Surname' => 'Test',
                ],
            ],
        ]);

        $this->assertSame('Test', $applicant->contactLastName());
    }

    /** @test */
    public function it_identifies_company_applicant_contact_email()
    {
        $applicant = new CompanyApplicant([
            'Contact' => [
                '@Email' => 'company.applicant@nodifi.test',
            ],
        ]);

        $this->assertSame('company.applicant@nodifi.test', $applicant->contactEmail());
    }

    /** @test */
    public function it_identifies_company_applicant_contact_mobile()
    {
        $applicant = new CompanyApplicant([
            'Contact' => [
                'OfficeMobile' => [
                    '@Number' => '0498 765 432',
                ],
            ],
        ]);

        $this->assertSame('0498765432', $applicant->contactMobile());
    }

    /** @test */
    public function it_identifies_company_applicant_contact_office()
    {
        $applicant = new CompanyApplicant([
            'Contact' => [
                'OfficePhone' => [
                    '@Number' => '08 8123 4567',
                ],
            ],
        ]);

        $this->assertSame('0881234567', $applicant->contactOffice());
    }

    /** @test */
    public function it_identifies_company_applicant_contact_other()
    {
        $applicant = new CompanyApplicant([
            'Contact' => [
                'OfficePhone' => [
                    '@Number' => '08 8123 4567',
                ],
            ],
        ]);

        $this->assertSame('0881234567', $applicant->contactOther());
    }

    /** @test */
    public function it_identifies_company_applicant_contact_home()
    {
        $applicant = new CompanyApplicant();

        $this->assertNull($applicant->contactHome());
    }

    /** @test */
    public function it_identifies_as_business_applicant()
    {
        $this->assertTrue((new CompanyApplicant)->isBusiness());
    }
}
