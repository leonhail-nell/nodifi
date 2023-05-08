<?php

namespace Tests\Unit\Lixi\Resource;

use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed\BusinessIncome;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Date;
use Illuminate\Testing\Assert;
use Tests\TestCase;

/**
 * @group Lixi
 * @group Lixi-Resource
 */
class SelfEmployedTest extends TestCase
{
    /** @test */
    public function it_identifies_current_business_income(): void
    {
        $employment = new SelfEmployed([
            'BusinessIncome' => [
                [
                    'start_date' => '2016-07-06',
                    'end_date' => null,
                ],
                [
                    'start_date' => '2009-04-04',
                    'end_date' => '2016-07-05',
                ],
            ],
        ]);

        tap($employment->currentIncome(), function (BusinessIncome $income) {
            $this->assertSame('2016-07-06', $income->startDate->toDateString());
            $this->assertNull($income->endDate);
        });
    }

    /** @test */
    public function it_identifies_previous_business_income(): void
    {
        $employment = new SelfEmployed([
            'BusinessIncome' => [
                [
                    'start_date' => '2016-07-06',
                    'end_date' => null,
                ],
                [
                    'start_date' => '2009-04-04',
                    'end_date' => '2016-07-05',
                ],
            ],
        ]);

        tap($employment->previousIncome(), function (Collection $income) {
            $this->assertNotEmpty($income);
            $this->assertInstanceOf(BusinessIncome::class, $income->first());
            $this->assertSame('2009-04-04', $income->first()->startDate->toDateString());
            $this->assertSame('2016-07-05', $income->first()->endDate->toDateString());
        });
    }

    /** @test */
    public function it_sorts_previous_business_income_by_start_date(): void
    {
        Carbon::setTestNow('2022-05-25');

        $employment = new SelfEmployed([
            'BusinessIncome' => [
                [
                    'start_date' => '2020-07-01',
                    'end_date' => '2021-06-30',
                ],
                [
                    'start_date' => '2021-07-01',
                    'end_date' => null,
                ],
                [
                    'start_date' => '2018-07-01',
                    'end_date' => '2019-06-30',
                ],
                [
                    'start_date' => '2019-07-01',
                    'end_date' => '2020-06-30',
                ],
            ],
        ]);

        tap($employment->previousIncome(), function (Collection $income) {
            $this->assertNotEmpty($income);
            $this->assertTrue($income->where('start_date', '2021-07-01')->isEmpty());
            $this->assertSame([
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
            ], $income->map(fn (BusinessIncome $income) => [
                'start_date' => $income->startDate->toDateString(),
                'end_date' => $income->endDate->toDateString(),
            ])->values()->all());
        });
    }

    /**
     * @test
     *
     * @dataProvider previousIncomeProvider
     *
     * @param  class-string  $class
     * @param  date-string  $start
     * @param  date-string  $end
     */
    public function it_matches_business_income_previous(
        string $field,
        string $status,
        string $start,
        string $end
    ): void {
        Carbon::setTestNow('2022-05-25');

        $employment = new SelfEmployed([
            '@Status' => $status,
            $field => [
                '@EndDate' => $end,
                '@ProfitBeforeTax' => 100000.00,
                '@StartDate' => $start,
            ],
        ]);

        tap($employment->income()->first(), function ($income) use ($start, $end) {
            $this->assertSame($start, $income['start_date']);
            $this->assertSame($end, $income['end_date']);
            $this->assertSame(100000.00, $income['gross_annual_income']);
        });
    }

    /** @test */
    public function it_falls_back_to_correct_business_income(): void
    {
        $employment = new SelfEmployed([
            '@Status' => 'Previous',
            'BusinessIncome' => [
                [
                    '@EndDate' => '2019-07-01',
                    '@ProfitBeforeTax' => 100000.00,
                    '@StartDate' => '2020-06-30',
                ],
                [
                    '@EndDate' => '2020-07-01',
                    '@ProfitBeforeTax' => 100000.00,
                    '@StartDate' => '2021-06-30',
                ],
            ],
        ]);

        tap($employment->income()->first(), function ($income) {
            $this->assertSame('2020-07-01', $income['end_date']);
            $this->assertSame('2021-06-30', $income['start_date']);
            $this->assertSame(100000.00, $income['gross_annual_income']);
        });
    }

    /** @test */
    public function it_normalises_business_income(): void
    {
        Carbon::setTestNow('2022-05-25');

        $employment = new SelfEmployed([
            'BusinessIncomePrior' => [
                'start_date' => '2018-07-01',
                'end_date' => '2019-06-30',
            ],
            'BusinessIncomeRecent' => [
                'start_date' => '2020-07-01',
                'end_date' => '2021-06-30',
            ],
            'BusinessIncomeYearToDate' => [
                'start_date' => '2021-07-01',
                'end_date' => null,
            ],
            'BusinessIncomePrevious' => [
                'start_date' => '2019-07-01',
                'end_date' => '2020-06-30',
            ],
        ]);

        Assert::assertArraySubset([
            [
                'end_date' => null,
                'start_date' => '2021-07-01',
            ],
            [
                'end_date' => '2021-06-30',
                'start_date' => '2020-07-01',
            ],
            [
                'end_date' => '2020-06-30',
                'start_date' => '2019-07-01',
            ],
            [
                'end_date' => '2019-06-30',
                'start_date' => '2018-07-01',
            ],
        ], $employment->income()->values()->all());
    }

    /** @test */
    public function it_dedupes_business_income(): void
    {
        $employment = new SelfEmployed([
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
            'BusinessIncomeYearToDate' => [
                'start_date' => '2021-07-01',
                'end_date' => null,
            ],
            'BusinessIncomeRecent' => [
                'start_date' => '2020-07-01',
                'end_date' => '2021-06-30',
            ],
        ]);

        $this->assertCount(2, $employment->income());
        Assert::assertArraySubset([
            [
                'start_date' => '2021-07-01',
                'end_date' => null,
            ],
            [
                'start_date' => '2020-07-01',
                'end_date' => '2021-06-30',
            ],
        ], $employment->income()->values()->all());
    }

    public function previousIncomeProvider(): iterable
    {
        yield 'Business income year to date' => [
            'BusinessIncomeYearToDate',
            'Primary',
            '2021-07-01',
            '2022-05-25',
        ];
        yield 'Business income recent' => [
            'BusinessIncomeRecent',
            'Previous',
            '2020-07-01',
            '2021-06-30',
        ];
        yield 'Business income previous' => [
            'BusinessIncomePrevious',
            'Previous',
            '2019-07-01',
            '2020-06-30',
        ];
        yield 'Business income prior' => [
            'BusinessIncomePrior',
            'Previous',
            '2018-07-01',
            '2019-06-30',
        ];
    }
}
