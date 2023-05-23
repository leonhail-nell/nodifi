<?php

namespace Tests\Unit\Lenders\Wisr\Mapping;

use App\Lenders\Integrations\Wisr\DataTransferObjects\Income;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\Wisr\ApplicationSubmission;

/**
 * @group Lenders
 * @group Lenders-Mapping
 * @group Lenders-Submission
 * @group Lenders-Wisr
 * @group Lenders-Wisr-Mapping
 */
final class IncomeTest extends ApplicationSubmission
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_an_income_object(): void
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
    ): void {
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
            'Weekly' => [119442.0, 119442.0, 'Weekly', 'monthly'],
            'Fortnightly' => [119442.0, 119442.0, 'Fortnightly', 'monthly'],
        ];
    }
}
