<?php

namespace Tests\Unit\Lenders\FinanceOne\Mapping\Individual\Employment;

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Employment\Current\Unemployment as CurrentUnemployment;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Employment\Previous\Unemployment as PreviousUnemployment;
use App\Models\Application\Income;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\FinanceOne\ApplicationSubmissionTest;

/**
 * @group Lenders
 * @group Lenders-Submission
 * @group Lenders-FinanceOne
 * @group Lenders-FinanceOne-Mapping
 */
final class UnemploymentTest extends ApplicationSubmissionTest
{
    use MatchesSnapshots;

    /**
     * @test
     *
     * @dataProvider employmentProvider
     */
    public function it_correctly_maps_unemployed_employment(
        string $incomeSituation,
        ?string $endDate,
        $class
    ) {
        $income = $this->application->incomes()->save(
            Income::factory()->secondarySuperannuation()->make([
                'start_date' => '2012-01-08',
                'end_date' => $endDate,
                'income_situation' => $incomeSituation,
            ])
        );

        $this->assertMatchesJsonSnapshot($class::fromIncome($income)->toArray());
    }

    /** @test */
    public function it_set_the_end_date_to_null_if_current_income()
    {
        $income = $this->application->incomes()->save(
            Income::factory()->secondarySuperannuation()->make([
                'end_date' => '2011-01-08',
                'income_situation' => 'current',
            ])
        );

        $this->assertNull(CurrentUnemployment::fromIncome($income)->toArray()['endDate']);
    }

    public function employmentProvider(): array
    {
        return [
            'Current Income' => ['current', null, CurrentUnemployment::class],
            'Previous Income' => ['previous', '2021-02-01', PreviousUnemployment::class],
        ];
    }
}
