<?php

namespace Tests\Unit\Lenders\FinanceOne\Mapping\Individual\Employment;

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Employment\Current\Benefit as CurrentBenefit;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Employment\Previous\Benefit as PreviousBenefit;
use App\Models\Application\Income;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\FinanceOne\ApplicationSubmissionTest;

/**
 * @group Lenders
 * @group Lenders-Submission
 * @group Lenders-FinanceOne
 * @group Lenders-FinanceOne-Mapping
 */
final class BenefitTest extends ApplicationSubmissionTest
{
    use MatchesSnapshots;

    /**
     * @test
     *
     * @dataProvider employmentProvider
     */
    public function it_correctly_maps_benefit_employment(
        string $incomeSituation,
        ?string $endDate,
        $class
    ) {
        $income = $this->application->incomes()->save(
            Income::factory()->secondaryAgePension()->make([
                'start_date' => '2011-01-08',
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
            Income::factory()->secondaryAgePension()->make([
                'end_date' => '2011-01-08',
                'income_situation' => 'current',
            ])
        );

        $this->assertNull(CurrentBenefit::fromIncome($income)->toArray()['endDate']);
    }

    public function employmentProvider(): array
    {
        return [
            'Current Income' => ['current', null, CurrentBenefit::class],
            'Previous Income' => ['previous', '2021-02-01', PreviousBenefit::class],
        ];
    }
}
