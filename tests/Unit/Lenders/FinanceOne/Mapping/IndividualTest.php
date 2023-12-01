<?php

namespace Tests\Unit\Lenders\FinanceOne\Mapping;

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual;
use App\Models\Application\Income;
use App\Nodifi\Enum\Kinds\Income as IncomeKind;
use Illuminate\Support\Arr;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\FinanceOne\ApplicationSubmissionTest;

/**
 * @group Lenders
 * @group Lenders-Submission
 * @group Lenders-FinanceOne
 * @group Lenders-FinanceOne-Mapping
 */
final class IndividualTest extends ApplicationSubmissionTest
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_applicant()
    {
        $individual = Individual::fromPerson($this->application->primaryApplicant())->toArray();

        $this->assertMatchesJsonSnapshot(
            Arr::except(
                $individual,
                ['residential.postal.address']
            )
        );
    }

    /** @test */
    public function it_correctly_maps_benefit_and_income_type()
    {
        $this->application->primaryApplicant()->incomes()->delete();

        $this->application->primaryApplicant()->incomes()->save(
            Income::factory()->make([
                'kind_id' => (string) IncomeKind::familyTaxBenefit(),
                'start_date' => '2011-01-08',
                'end_date' => null,
                'income_situation' => 'current',
            ])
        );

        $individual = Individual::fromPerson($this->application->primaryApplicant())->toArray();

        $this->assertNotEmpty($individual['employment']['current']['benefits']);
        $this->assertSame('benefit_family_tax', $individual['employment']['current']['benefits'][0]['benefitType']);
        $this->assertSame('benefit_family_tax', $individual['incomes'][0]['type']);
    }
}
