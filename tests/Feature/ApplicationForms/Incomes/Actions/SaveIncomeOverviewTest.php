<?php

declare(strict_types=1);

use App\ApplicationForms\Incomes\Actions\SaveIncomeOverview;
use App\ApplicationForms\Incomes\Data\Forms\IncomeForm\IncomeFormData;
use App\ApplicationForms\Incomes\Data\Forms\IncomeForm\IncomeFormTraveller;
use App\Enums\YesNo;
use App\Models\Application\Income;
use App\Nodifi\Enum\Values\EmploymentJobStatus;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('saves the income data', function () {
    $data = IncomeFormData::fromIncome(Income::factory()->selfEmployed()->make([
        'start_date' => '1994-06-24',
        'end_date' => '2008-01-01',
        'employment_on_probation' => YesNo::No->value,
        'employment_job_status' => (string) EmploymentJobStatus::fullTime(),
        'job_title' => 'Software Engineer',
    ]));

    $traveller = (new SaveIncomeOverview())->__invoke(new IncomeFormTraveller(
        Income::factory()->create(),
        $data
    ));

    expect($traveller->income)
        ->start_date->format('Y-m-d')->toBe('1994-06-24')
        ->end_date->format('Y-m-d')->toBe('2008-01-01')
        ->employment_on_probation->toBe(YesNo::No->value)
        ->employment_job_status->toBe((string) EmploymentJobStatus::fullTime())
        ->job_title->toBe('Software Engineer');
});
