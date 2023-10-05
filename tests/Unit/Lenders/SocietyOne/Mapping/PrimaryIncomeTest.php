<?php

namespace Tests\Unit\Lenders\SocietyOne\Mapping;

use App\Lenders\Integrations\SocietyOne\DataTransferObjects\PrimaryIncome;
use App\Models\Application\Application;
use App\Models\Application\Income;
use App\Nodifi\Money\Money;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\SocietyOne\ApplicationSubmissionTest;

/**
 * @group Lenders
 * @group Lenders-Submission
 * @group Lenders-SocietyOne
 * @group Lenders-SocietyOne-Mapping
 */
final class PrimaryIncomeTest extends ApplicationSubmissionTest
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_sets_primary_income_for_nbs(): void
    {
        $application = Application::factory()->consumerIndividualNbs()->create();

        $application->getPrimaryPerson()->incomes()->save(
            Income::factory()->currentPaygEmployment()->create()
        )->application()->associate($application)->save();

        $application->people->first->isNonBorrower()->incomes()->save(
            $spouseIncome = Income::factory()->currentPaygEmployment()->create([
                'abn' => '89105230019',
                'employment_contact_person' => 'Abbigail Casper',
                'contact_person_direct_mobile' => '9958757696',
                'job_title' => 'Developer',
                'employment_job_status' => 'Full-Time',
                'employment_on_probation' => 'No',
                'gross_annual_income' => 10000,
                'start_date' => '2018-01-01',
                'end_date' => null,
                'estimated_term_in_months' => null,
                'net_income' => 56200,
            ])
        )->application()->associate($application)->save();

        $primaryIncome = PrimaryIncome::fromModel($application);

        $this->assertEquals(Money::make($spouseIncome->gross_annual_income), $primaryIncome->partnerIncome);
    }

    /**
     * @test
     *
     * @dataProvider employmentJobStatusProvider
     */
    public function it_correctly_sets_income_type(string $employmentJobStatus, string $expected): void
    {
        $application = Application::factory()->consumerIndividual()->create();
        $application->primaryApplicant()->incomes()->delete();

        $application->primaryApplicant()->incomes()->save(
            Income::factory()->centrelink()->create([
                'income_situation' => 'Current',
                'employment_job_status' => $employmentJobStatus,
                'gross_annual_income' => 10000,
                'net_monthly_amount' => 23000,
                'start_date' => '2018-01-01',
                'end_date' => null,
                'estimated_term_in_months' => null,
                'net_income' => 56200,
            ])
        )->application()->associate($application)->save();

        $primaryIncome = PrimaryIncome::fromModel($application)->toArray();

        $this->assertSame($expected, $primaryIncome['type']);
    }

    public function employmentJobStatusProvider(): array
    {
        return [
            'Full-Time' => ['Full-Time', 'Full-time'],
            'Part-Time' => ['Part-Time', 'Part-time'],
            'Casual' => ['Casual', 'Casual'],
            'Contract' => ['Contract', 'Seasonal'],
            'Self-Employed - Sole-Trader' => ['Self-Employed - Sole-Trader', 'Self-employed'],
            'Self-Employed - Company' => ['Self-Employed - Company', 'Self-employed'],
            'Self-Employed - Other' => ['Self-Employed - Other', 'Self-employed'],
            'Not Gainfully Employed' => ['Not Gainfully Employed', 'Other'],
            'Other Income' => ['Other Income', 'Other'],
        ];
    }
}
