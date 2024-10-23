<?php

declare(strict_types=1);

use App\Lenders\Integrations\SocietyOne\DataTransferObjects\PrimaryIncome;
use App\Models\Application\Application;
use App\Models\Application\Income;
use App\Nodifi\Money\Money;
use Tests\Unit\Lenders\SocietyOne\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-SocietyOne', 'Lenders-SocietyOne-Mapping');

it('correctly sets primary income for nbs', function () {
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

    expect($primaryIncome->partnerIncome)->toEqual(Money::make($spouseIncome->gross_annual_income));
});

it('correctly sets income type', function (string $employmentJobStatus, string $expected) {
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

    expect($primaryIncome['type'])->toBe($expected);
})->with('employmentJobStatusProvider');

it('only maps current income as primary income', function () {
    $application = Application::factory()->consumerIndividual()->create();
    $application->primaryApplicant()->incomes()->delete();

    $application->primaryApplicant()->incomes()->save(
        Income::factory()->currentPaygEmployment()->create([
            'net_monthly_amount' => 15000.0,
        ])
    )->application()->associate($application)->save();

    $application->primaryApplicant()->incomes()->save(
        Income::factory()->secondarySuperannuation()->create()
    )->application()->associate($application)->save();

    $primaryIncome = PrimaryIncome::fromModel($application->refresh());

    expect($primaryIncome->amount)->toEqual(Money::make(15000.0));
});

it('correctly gets primary income amount', function (
    string $applicationType,
    string $primaryApplicant,
) {
    $application = Application::factory()->{$applicationType}()->create();
    $application->{$primaryApplicant}()->incomes()->delete();

    $application->{$primaryApplicant}()->incomes()->save(
        Income::factory()->currentPaygEmployment()->create([
            'net_monthly_amount' => 15000.0,
        ])
    )->application()->associate($application)->save();

    $application->{$primaryApplicant}()->incomes()->save(
        Income::factory()->secondarySuperannuation()->create()
    )->application()->associate($application)->save();

    $primaryIncome = PrimaryIncome::fromModel($application->refresh());

    expect($primaryIncome->amount)->toEqual(Money::make(15000.0));
})->with([
    'Consumer Individual - Primary Person' => ['consumerIndividual', 'primaryApplicant'],
    'Sole Trader - Primary Person' => ['commercialIndividual', 'primaryApplicant'],
    'Commercial - Primary Business' => ['commercialEntity', 'primaryBusiness'],
]);

dataset('employmentJobStatusProvider', function () {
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
});
