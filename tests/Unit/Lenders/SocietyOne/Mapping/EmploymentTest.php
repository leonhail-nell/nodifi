<?php

namespace Tests\Unit\Lenders\SocietyOne\Mapping;

use App\Lenders\Integrations\SocietyOne\DataTransferObjects\Employment;
use App\Models\Application\Application;
use App\Models\Application\Income;
use Tests\Unit\Lenders\SocietyOne\ApplicationSubmissionTest;

/**
 * @group Lenders
 * @group Lenders-Submission
 * @group Lenders-SocietyOne
 * @group Lenders-SocietyOne-Mapping
 */
final class EmploymentTest extends ApplicationSubmissionTest
{
    /**
     * @test
     *
     * @dataProvider employmentJobStatusProvider
     */
    public function it_correctly_sets_employment_type(string $employmentJobStatus, string $expected): void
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
                'lender_society_one_occupation' => 'Professional',
                'net_income' => 56200,
            ])
        )->application()->associate($application)->save();

        $primaryIncome = Employment::fromModel($application)->toArray();

        $this->assertSame($expected, $primaryIncome['employmentType']);
    }

    public function employmentJobStatusProvider(): array
    {
        return [
            'Full-Time' => ['Full-Time', 'Full-time'],
            'Part-Time' => ['Part-Time', 'Part-time'],
            'Casual' => ['Casual', 'Casual'],
            'Contract' => ['Contract', 'Contract'],
            'Self-Employed - Sole-Trader' => ['Self-Employed - Sole-Trader', 'Self-employed'],
            'Self-Employed - Company' => ['Self-Employed - Company', 'Self-employed'],
            'Self-Employed - Other' => ['Self-Employed - Other', 'Self-employed'],
            'Not Gainfully Employed' => ['Not Gainfully Employed', 'Unemployed'],
            'Other Income' => ['Other Income', 'Unemployed'],
        ];
    }
}
