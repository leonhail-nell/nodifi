<?php

namespace Tests\Unit\Lenders\Money3\Mapping;

use App\Lenders\Integrations\Money3\DataTransferObjects\Income;
use App\Lenders\Integrations\Money3\Enum\Frequency;
use App\Models\Application\Income as NodifiIncome;
use Illuminate\Support\Arr;
use Spatie\Enum\Phpunit\EnumAssertions;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\Money3\ApplicationSubmissionTest;

/**
 * @group Lenders
 * @group Lenders-Submission
 * @group Lenders-Money3
 * @group Lenders-Money3-Mapping
 */
final class IncomeTest extends ApplicationSubmissionTest
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_income()
    {
        $this->assertMatchesJsonSnapshot(
            Arr::except(
                Income::fromModel($this->application->primaryApplicant()->incomes->first())->toArray(),
                ['owners', 'employmentId']
            )

        );
    }

    /** @test */
    public function it_links_to_owners()
    {
        $income = Income::fromModel($this->application->primaryApplicant()->incomes->first())->toArray();

        $this->assertEquals(1, count($income['owners']));
    }

    /** @test */
    public function it_omits_employment_id_when_income_is_not_payg()
    {
        $incomeData = $this->application->primaryApplicant()->incomes()->save(
            NodifiIncome::factory()->secondaryAgePension()->make()
        );

        $income = Income::fromModel($incomeData)->toArray();

        $this->assertArrayNotHasKey('employmentId', $income);
    }

    /** @test */
    public function it_always_sets_frequency_to_monthly()
    {
        $income = Income::fromModel($this->application->primaryApplicant()->incomes->first());

        EnumAssertions::assertSameEnum(Frequency::monthly(), $income->frequency);
    }

    /**
     * @test
     *
     * @dataProvider incomeAmountProvider
     */
    public function it_correctly_computes_income_amount_to_monthly(
        string $incomePeriod,
        float $amount,
        float $expected
    ) {
        $incomeData = $this->application->primaryApplicant()->incomes->first();
        $incomeData->update([
            'income_period' => $incomePeriod,
            'net_monthly_amount' => $amount,
        ]);

        $income = Income::fromModel($incomeData)->toArray();

        $this->assertSame($expected, $income['amount']);
    }

    public function incomeAmountProvider(): iterable
    {
        yield 'Weekly' => ['Weekly', 2000.0, 8666.67];
        yield 'Annual' => ['Annual', 25000.0, 2083.33];
        yield 'Fortnightly' => ['Fortnightly', 3500.0, 7583.33];
    }
}
