<?php

declare(strict_types=1);

use App\Lenders\Integrations\SocietyOne\DataTransferObjects\AdditionalIncome;
use App\Models\Application\Application;
use App\Models\Application\Income;
use App\Nodifi\Money\Money;
use Tests\Unit\Lenders\SocietyOne\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-SocietyOne', 'Lenders-SocietyOne-Mapping');

it('correctly sets amount for persons additional income', function () {
    $application = Application::factory()->consumerIndividual()->create();

    $application->primaryApplicant()->incomes()->save(
        $income = Income::factory()->secondaryPaygEmployment()->create([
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
            'net_monthly_amount' => 56200,
        ])
    )->application()->associate($application)->save();

    $additionalIncome = AdditionalIncome::fromModel($application->primaryApplicant(), $income);

    expect($additionalIncome->amount)->toEqual(Money::make(56200));
});
