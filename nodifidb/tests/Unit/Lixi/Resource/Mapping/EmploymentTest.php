<?php

namespace Tests\Unit\Lixi\Resource\Mapping;

use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment;
use Illuminate\Foundation\Testing\Assert;
use Tests\Unit\Lixi\Resource\MappingTest;

/**
 * @group Lixi
 * @group Lixi-Mapping
 */
class EmploymentTest extends MappingTest
{
    /** @test */
    public function it_correctly_maps_employment()
    {
        $employment = new Employment($this->fixture('employment-payg'));

        Assert::assertArraySubset([
            [
                'references' => [
                    'employer_id' => 'EmployerCompany_2948158',
                ],
                'employment_job_status' => 'Full-Time',
                'income_situation' => 'Current',
                'job_title' => 'Head of Sweeping',
                'end_date' => null,
                'start_date' => '2013-05-04',
                'kind_id' => '12-28',
                'additional_notes' => 'PAYG Employment',
                'bonus_monthly_net' => 208.33,
                'commission_monthly_net' => 416.67,
                'income_period' => 'Weekly',
                'net_income' => 57000.00,
                'net_monthly_amount' => 2166.67,
                'net_standard_pay' => 500.00,
                'overtime_pay_monthly_net' => 2166.67,
                'work_allowance_net_monthly' => 166.67,
            ],
        ], $employment->toNodifi());
    }
}
