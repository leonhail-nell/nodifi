<?php

namespace Tests\Unit\Lenders\Wisr\Mapping;

use App\Lenders\Integrations\Wisr\DataTransferObjects\Income;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\Wisr\ApplicationSubmissionTest;

/**
 * @group Lenders
 * @group Lenders-Submission
 * @group Lenders-Wisr
 * @group Lenders-Wisr-Mapping
 */
final class IncomeTest extends ApplicationSubmissionTest
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_an_income_object()
    {
        $this->assertMatchesJsonSnapshot(
            Income::fromModel(
                $this->traveler->getApplication()->getPrimaryPerson()->incomes->first->isCurrent(),
            )->toArray()
        );
    }

    /**
     * @test
     *
     * @dataProvider netAmountProvider
     */
    public function it_computes_net_amount_correctly(
        float $actualAmount,
        float $expectedAmount,
        string $actualFrequency,
        string $expectedFrequency
    ) {
        $income = $this->traveler->getApplication()->getPrimaryPerson()->incomes->first->isCurrent();
        $income->update([
            'net_monthly_amount' => $actualAmount,
            'income_period' => $actualFrequency,
        ]);

        tap(Income::fromModel($income)->toArray(), function (array $serialised) use ($expectedAmount, $expectedFrequency) {
            $this->assertEquals($expectedAmount, $serialised['netAmount']);
            $this->assertSame($expectedFrequency, $serialised['incomeFrequency']);
        });
    }

    public function netAmountProvider(): array
    {
        return [
            'Monthly' => [119442.0, 119442.0, 'Monthly', 'monthly'],
            'Weekly' => [119442.0, 517582.0, 'Weekly', 'weekly'],
            'Fortnightly' => [119442.0, 258791.0, 'Fortnightly', 'fortnightly'],
        ];
    }
}
