<?php

namespace Tests\Unit\Lixi\Resource\Mapping;

use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed;
use Illuminate\Foundation\Testing\Assert;
use Illuminate\Support\Facades\Date;
use Tests\Unit\Lixi\Resource\MappingTest;

/**
 * @group Lixi
 * @group Lixi-Mapping
 */
class SelfEmployedTest extends MappingTest
{
    /** @test */
    public function it_correctly_maps_self_employment()
    {
        Date::setTestNow('2022-05-25');

        $employment = new SelfEmployed($this->fixture('employment-self-employed'));

        Assert::assertArraySubset([
            [
                'references' => [
                    'employer_id' => 'EmployerCompany_2948154',
                ],
                'kind_id' => '12-29',
                'employment_job_status' => 'Self-Employed - Sole-Trader',
                'income_situation' => 'Previous',
                'reporting_period' => 'Previous FY',
                'gross_annual_income' => 100000.00,
                'income_period' => 'Annual',
                'start_date' => '2009-04-04',
                'end_date' => '2016-07-05',
            ],
        ], $employment->toNodifi());
    }
}
