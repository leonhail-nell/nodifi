<?php

namespace Tests\Unit\Lixi\Resource;

use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\PreviousName;
use Illuminate\Support\Collection;
use Illuminate\Testing\Assert;
use Tests\Concerns\HasPayloads;
use Tests\TestCase;

/**
 * @group Lixi
 * @group Lixi-Resource
 */
class PersonApplicantTest extends TestCase
{
    use HasPayloads;

    /** @test */
    public function it_can_identify_income_for_a_person_applicant(): void
    {
        $person = new PersonApplicant($this->fixture('lixi/employed-person-applicant'));

        tap($person->income(), function (Collection $income) {
            $this->assertCount(2, $income);

            Assert::assertArraySubset([
                [
                    'incomeable_type' => 'people',
                    'incomeable_id' => 'Family_5163095',
                    'employer_id' => 'EmployerCompany_2948153',
                    'kind_id' => '12-28',
                    'employment_job_status' => 'Full-Time',
                    'start_date' => '2017-04-05',
                ],
                [
                    'incomeable_type' => 'people',
                    'incomeable_id' => 'Family_5163095',
                    'employer_id' => 'EmployerCompany_2948154',
                    'kind_id' => '12-29',
                    'employment_job_status' => 'Self-Employed - Sole-Trader',
                    'start_date' => '2009-04-04',
                ],
            ], $income);
        });
    }

    /** @test */
    public function it_identifies_self_employed_employment_with_no_income(): void
    {
        $person = new PersonApplicant($this->fixture('lixi/employed-person-no-self-employed-income'));

        tap($person->income(), function (Collection $income) {
            $this->assertCount(1, $income);

            Assert::assertArraySubset([
                [
                    'incomeable_type' => 'people',
                    'incomeable_id' => 'Family_5163095',
                    'employer_id' => 'EmployerCompany_2948154',
                    'kind_id' => '12-29',
                    'employment_job_status' => 'Self-Employed - Sole-Trader',
                    'start_date' => '2009-04-04',
                    'gross_annual_income' => 0,
                    'reporting_period' => null,
                    'income_situation' => 'Previous',
                ],
            ], $income);
        });
    }

    /** @test */
    public function it_supports_single_previous_name(): void
    {
        $personApplicant = new PersonApplicant([
            '@HasPreviousName' => 'Yes',
            'PreviousName' => [
                '@Surname' => 'Smith',
            ],
        ]);

        $this->assertIsArray($personApplicant->previousName);
        $this->assertContainsOnlyInstancesOf(PreviousName::class, $personApplicant->previousName);
    }

    /** @test */
    public function it_supports_multiple_previous_name(): void
    {
        $personApplicant = new PersonApplicant([
            '@HasPreviousName' => 'Yes',
            'PreviousName' => [
                [
                    '@Surname' => 'Smith',
                ],
                [
                    '@Surname' => 'Saget',
                ],
            ],
        ]);

        $this->assertIsArray($personApplicant->previousName);
        $this->assertContainsOnlyInstancesOf(PreviousName::class, $personApplicant->previousName);
    }

    /** @test */
    public function it_supports_no_previous_name(): void
    {
        $personApplicant = new PersonApplicant([
            '@HasPreviousName' => 'No',
        ]);

        $this->assertNull($personApplicant->previousName);
    }

    /** @test */
    public function it_identifies_person_applicant_contact_first_name()
    {
        $applicant = new PersonApplicant([
            'PersonName' => [
                '@FirstName' => 'Testy',
            ],
        ]);

        $this->assertSame('Testy', $applicant->contactFirstName());
    }

    /** @test */
    public function it_identifies_person_applicant_contact_last_name()
    {
        $applicant = new PersonApplicant([
            'PersonName' => [
                '@Surname' => 'Test',
            ],
        ]);

        $this->assertSame('Test', $applicant->contactLastName());
    }

    /** @test */
    public function it_identifies_person_applicant_contact_email()
    {
        $applicant = new PersonApplicant([
            'Contact' => [
                'EmailAddress' => [
                    [
                        '@Email' => 'person.applicant@nodifi.test',
                    ],
                ],
            ],
        ]);

        $this->assertSame('person.applicant@nodifi.test', $applicant->contactEmail());
    }

    /** @test */
    public function it_identifies_person_applicant_contact_mobile()
    {
        $applicant = new PersonApplicant([
            'Contact' => [
                'Mobile' => [
                    '@Number' => '0498 765 432',
                ],
            ],
        ]);

        $this->assertSame('0498765432', $applicant->contactMobile());
    }

    /** @test */
    public function it_identifies_person_applicant_contact_office()
    {
        $applicant = new PersonApplicant([
            'Contact' => [
                'WorkPhone' => [
                    '@Number' => '08 8123 4567',
                ],
            ],
        ]);

        $this->assertSame('0881234567', $applicant->contactOffice());
    }

    /** @test */
    public function it_identifies_person_applicant_contact_home()
    {
        $applicant = new PersonApplicant([
            'Contact' => [
                'HomePhone' => [
                    '@Number' => '08 8765 4321',
                ],
            ],
        ]);

        $this->assertSame('0887654321', $applicant->contactHome());
    }

    /** @test */
    public function it_identifies_person_applicant_contact_other()
    {
        $applicant = new PersonApplicant([
            'Contact' => [
                'HomePhone' => [
                    '@Number' => '08 8765 4321',
                ],
            ],
        ]);

        $this->assertSame('0887654321', $applicant->contactOther());
    }

    /** @test */
    public function it_does_not_identify_as_business()
    {
        $this->assertFalse((new PersonApplicant)->isBusiness());
    }
}
