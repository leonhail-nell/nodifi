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
    public function it_can_identify_income_for_a_person_applicant()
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
    public function it_identifies_self_employed_employment_with_no_income()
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
    public function it_supports_single_previous_name()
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
    public function it_supports_multiple_previous_name()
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
    public function it_supports_no_previous_name()
    {
        $personApplicant = new PersonApplicant([
            '@HasPreviousName' => 'No',
        ]);

        $this->assertNull($personApplicant->previousName);
    }
}
