<?php

namespace Tests\Unit\Lixi\Resource;

use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant;
use Illuminate\Foundation\Testing\Assert;
use Illuminate\Support\Collection;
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
                    'kind_id' => '12-28',
                    'references' => [
                        'employer_id' => 'EmployerCompany_2948153',
                    ],
                    'employment_job_status' => 'Full-Time',
                    'start_date' => '2017-04-05',
                ],
                [
                    'kind_id' => '12-29',
                    'references' => [
                        'employer_id' => 'EmployerCompany_2948154',
                    ],
                    'employment_job_status' => 'Self-Employed - Sole-Trader',
                    'start_date' => '2009-04-04',
                ],
            ], $income);
        });
    }
}
