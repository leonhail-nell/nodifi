<?php

declare(strict_types=1);

use App\Lenders\Integrations\SocietyOne\DataTransferObjects\Employment;
use App\Models\Application\Application;
use App\Models\Application\Income;
use Tests\Unit\Lenders\SocietyOne\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-SocietyOne', 'Lenders-SocietyOne-Mapping');

it('correctly sets employment type', function (string $employmentJobStatus, string $expected) {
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

    expect($primaryIncome['employmentType'])->toBe($expected);
})->with('employmentJobStatusProvider');

dataset('employmentJobStatusProvider', function () {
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
});
