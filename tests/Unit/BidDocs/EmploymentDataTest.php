<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\Income;
use App\Nodifi\Enum\Values\EmploymentJobStatus;
use App\Traits\BidPDF;
use Tests\Concerns\MatchesSnapshots;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    BidPDF::class,
    MatchesSnapshots::class
);

it('correctly returns employment details', function () {
    $application = Application::factory()->consumerIndividual()->create();

    $application->primaryApplicant()->currentIncome()->update([
        'job_title' => 'Senior Manager',
    ]);

    expect($this->getBorrowerSummary($application)['Jane Smith'])
        ->employment_history
        ->toEqualCanonicalizing([
            'Current' => [
                [
                    'record_type' => 'PAYG Employment',
                    'job_title' => 'Senior Manager',
                    'employer_name' => "Vianca's Corporation",
                    'from' => '01 Aug 2016 - Current',
                    'employment_situation' => 'Current',
                    'employer_job_status' => 'Full-Time',
                ],
            ],
        ]);
});

it('correctly returns employment details with multiple income situations', function () {
    $application = Application::factory()->consumerIndividual()->create();

    $application->primaryApplicant()->currentIncome()->update([
        'job_title' => 'Senior Manager',
    ]);

    $application->primaryApplicant()->incomes()->save(
        Income::factory()
            ->secondarySelfEmployed()
            ->make([
                'job_title' => 'Web Developer',
                'business_name' => 'Kramerica Industries',
                'start_date' => '2018-01-25',
                'employment_job_status' => EmploymentJobStatus::partTime()->value,
            ])
    );

    $application->primaryApplicant()->incomes()->save(
        Income::factory()
            ->previousPaygEmployment()
            ->make([
                'job_title' => 'Junior Software Engineer',
                'employer_name' => 'Software Guros',
                'start_date' => '2012-08-23',
                'end_date' => '2016-08-01',
                'employment_job_status' => EmploymentJobStatus::fullTime()->value,
            ])
    );

    expect($this->getBorrowerSummary($application)['Jane Smith'])
        ->employment_history
        ->toEqualCanonicalizing([
            'Secondary' => [
                [
                    'record_type' => 'Self-Employed',
                    'job_title' => 'Web Developer',
                    'employer_name' => 'Kramerica Industries',
                    'from' => '25 Jan 2018 - Current',
                    'employment_situation' => 'Secondary',
                    'employer_job_status' => 'Part-Time',
                ],
            ],
            'Current' => [
                [
                    'record_type' => 'PAYG Employment',
                    'job_title' => 'Senior Manager',
                    'employer_name' => "Vianca's Corporation",
                    'from' => '01 Aug 2016 - Current',
                    'employment_situation' => 'Current',
                    'employer_job_status' => 'Full-Time',
                ],
            ],
            'Previous' => [
                [
                    'record_type' => 'PAYG Employment',
                    'job_title' => 'Junior Software Engineer',
                    'employer_name' => 'Software Guros',
                    'from' => '23 Aug 2012 - 01 Aug 2016',
                    'employment_situation' => 'Previous',
                    'employer_job_status' => 'Full-Time',
                ],
            ],
        ]);
});
