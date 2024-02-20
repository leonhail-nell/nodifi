<?php

namespace Tests\Unit\Lixi\Resource;

use App\Nodifi\Enum\Values\IncomeSituation;
use App\Nodifi\Enum\Values\ReportingPeriod;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed\BusinessIncome;
use Illuminate\Support\Carbon;
use Tests\TestCase;

/**
 * @group Lixi
 * @group Lixi-Resource
 */
class BusinessIncomeTest extends TestCase
{
    /**
     * @test
     *
     * @dataProvider businessIncomeProvider
     */
    public function it_identifies_business_income(
        ?string $start,
        ?string $end,
        bool $isCurrent,
        bool $isPrevious,
        ?string $reportingPeriod,
        string $incomeSituation,
    ): void {
        Carbon::setTestNow('2022-05-24');

        $income = new BusinessIncome([
            'start_date' => $start,
            'end_date' => $end,
        ]);

        $this->assertSame($isCurrent, $income->isCurrent());
        $this->assertSame($isPrevious, $income->isPrevious());
        $this->assertTrue($income->situation()->equals(IncomeSituation::from($incomeSituation)));

        if (is_null($reportingPeriod)) {
            $this->assertNull($income->reportingPeriod());
        } else {
            $this->assertTrue($income->reportingPeriod()->equals(ReportingPeriod::from($reportingPeriod)));
        }
    }

    public static function businessIncomeProvider(): iterable
    {
        yield 'No end date' => ['2022-05-01', null, true, false, 'Current FY YTD', 'Current'];
        yield 'End of financial year' => ['2022-05-01', '2022-06-30', true, false, 'Current FY YTD', 'Current'];
        yield 'Past end date' => ['2022-05-01', '2022-05-23', false, true, 'Previous FY', 'Previous'];
        yield 'Overlapping end date' => ['2022-05-01', '2022-05-24', true, false, 'Current FY YTD', 'Current'];
    }
}
