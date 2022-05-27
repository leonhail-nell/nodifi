<?php

namespace Tests\Unit\Lixi\Resource;

use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant;
use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\Income;
use Tests\TestCase;

class CompanyApplicantTest extends TestCase
{
    /** @test */
    public function it_identifies_net_monthly_income()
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

        $this->assertContainsOnlyInstancesOf(Income::class, $applicant->income());
        $this->assertSame([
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
        ], $applicant->income()->map(fn (Income $income) => [
            'start_date' => optional($income->startDate)->toDateString(),
            'end_date' => optional($income->endDate)->toDateString(),
        ])->values()->all());
    }

    /** @test */
    public function it_dedupes_company_applicant_income()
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
        $this->assertSame([
            [
                'start_date' => '2021-07-01',
                'end_date' => null,
            ],
            [
                'start_date' => '2020-07-01',
                'end_date' => '2021-06-30',
            ],
        ], $applicant->income()->map(fn (Income $income) => [
            'start_date' => $income->startDate->toDateString(),
            'end_date' => optional($income->endDate)->toDateString(),
        ])->values()->all());
    }
}
