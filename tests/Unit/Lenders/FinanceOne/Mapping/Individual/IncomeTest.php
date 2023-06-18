<?php

namespace Tests\Unit\Lenders\FinanceOne\Mapping\Individual;

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Income;
use App\Models\Application\Income as NodifiIncome;
use App\Nodifi\Enum\Kinds\Income as IncomeKind;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\FinanceOne\ApplicationSubmissionTest;

/**
 * @group Lenders
 * @group Lenders-Submission
 * @group Lenders-FinanceOne
 * @group Lenders-FinanceOne-Mapping
 */
final class IncomeTest extends ApplicationSubmissionTest
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_incomes()
    {
        $this->application->primaryApplicant()->incomes()->delete();

        $this->application->primaryApplicant()->incomes()->save(
            NodifiIncome::factory()->currentPaygEmployment()->create()
        );

        $this->assertMatchesJsonSnapshot(Income::fromIncome($this->application->primaryApplicant()->incomes()->first())->toArray());

    }

    /** @test */
    public function it_returns_benefit_amount_if_centrelink()
    {
        $this->application->primaryApplicant()->incomes()->delete();

        $this->application->primaryApplicant()->incomes()->save(
            NodifiIncome::factory()->currentPaygEmployment()->create([
                'kind_id' => IncomeKind::agePension(),
                'benefit_amount' => 4000,
                'net_monthly_amount' => 5000,

            ])
        );

        $income = Income::fromIncome($this->application->primaryApplicant()->incomes()->first())->toArray();

        $this->assertEquals($income['value'], $this->application->primaryApplicant()->incomes()->first()->benefit_amount);
    }

    /** @test */
    public function it_returns_net_monthly_amount_if_centrelink()
    {
        $this->application->primaryApplicant()->incomes()->delete();

        $this->application->primaryApplicant()->incomes()->save(
            NodifiIncome::factory()->currentPaygEmployment()->create([
                'kind_id' => IncomeKind::businessIncome(),
                'benefit_amount' => 4000,
                'net_monthly_amount' => 5000,

            ])
        );

        $income = Income::fromIncome($this->application->primaryApplicant()->incomes()->first())->toArray();

        $this->assertEquals($income['value'], $this->application->primaryApplicant()->incomes()->first()->net_monthly_amount);
    }

    /** @test */
    public function it_returns_comment_not_null_if_other_income()
    {
        $this->application->primaryApplicant()->incomes()->delete();

        $this->application->primaryApplicant()->incomes()->save(
            NodifiIncome::factory()->currentPaygEmployment()->create([
                'kind_id' => IncomeKind::otherIncome(),
            ])
        );

        $income = Income::fromIncome($this->application->primaryApplicant()->incomes()->first())->toArray();

        $this->assertNotNull($income['comment']);
    }
}
