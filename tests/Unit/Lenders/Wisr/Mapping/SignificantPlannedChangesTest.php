<?php

declare(strict_types=1);

use App\Lenders\Integrations\Wisr\DataTransferObjects\SubmitApplication\Applicant\SignificantPlannedChanges;
use App\Models\Application\Application;
use App\Models\Application\Person;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-Wisr', 'Lenders-Wisr-Actions');

it('correctly sets significant planned changes object', function () {
    $application = Application::factory()->create();
    $person = $application->people()->save(
        Person::factory()->make([
            'lender_wisr_has_significant_plan' => true,
            'lender_wisr_expense_increase_short_term' => true,
            'lender_wisr_expense_increase_long_term' => true,
            'lender_wisr_income_decrease_short_term' => true,
            'lender_wisr_income_decrease_long_term' => true,
        ])
    );
    expect(
        SignificantPlannedChanges::fromModel($person)->toArray()
    )->toMatchSnapshot();
});
