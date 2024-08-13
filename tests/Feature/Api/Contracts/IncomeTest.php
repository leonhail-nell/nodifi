<?php

namespace Tests\Feature\Api\Contracts;

use App\Models\Application\Income;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MakesJsonApiRequests::class,
)->group('Contract');

beforeEach(function () {
    Passport::actingAs($this->resolveActor('admin'));
});

it('can list income resource', function (): void {
    Income::factory()->times(20)->create();

    $this
        ->withResourceType('incomes')
        ->doSearch()
        ->assertOk()
        ->assertJsonSchema('schemas/income.index.json');
});

it('can show income resource', function (): void {
    /** @var \App\Models\Application\Income */
    $income = Income::factory()->create();

    $this
        ->withResourceType('incomes')
        ->doRead($income->getKey())
        ->assertOk()
        ->assertFetchedOne($income)
        ->assertJsonSchema('schemas/income.show.json');
});

it('sets valid employment job status enum values', function (?string $employmentJobStatus): void {
    /** @var \App\Models\Application\Income */
    $income = Income::factory()->withApplication()->create([
        'employment_job_status' => $employmentJobStatus,
    ]);

    $this
        ->withResourceType('incomes')
        ->doRead($income->getKey())
        ->assertOk()
        ->assertFetchedOne($income)
        ->assertJsonSchema('schemas/income.show.json');
})->with('employmentJobStatusDataProvider');

it('sets valid employment on probation enum values', function (?string $employmentOnProbation): void {
    /** @var \App\Models\Application\Income */
    $income = Income::factory()->withApplication()->create([
        'employment_on_probation' => $employmentOnProbation,
    ]);

    $this
        ->withResourceType('incomes')
        ->doRead($income->getKey())
        ->assertOk()
        ->assertFetchedOne($income)
        ->assertJsonSchema('schemas/income.show.json');
})->with('employmentOnProbationDataProvider');

it('sets valid income period enum values', function (?string $incomePeriod): void {
    /** @var \App\Models\Application\Income */
    $income = Income::factory()->withApplication()->create([
        'income_period' => $incomePeriod,
    ]);

    $this
        ->withResourceType('incomes')
        ->doRead($income->getKey())
        ->assertOk()
        ->assertFetchedOne($income)
        ->assertJsonSchema('schemas/income.show.json');
})->with('incomePeriodDataProvider');

it('sets valid income situation enum values', function (?string $incomeSituation): void {
    /** @var \App\Models\Application\Income */
    $income = Income::factory()->withApplication()->create([
        'income_situation' => $incomeSituation,
    ]);

    $this
        ->withResourceType('incomes')
        ->doRead($income->getKey())
        ->assertOk()
        ->assertFetchedOne($income)
        ->assertJsonSchema('schemas/income.show.json');
})->with('incomeSituationProvider');

it('sets valid no income reason enum values', function (?string $noIncomeReason): void {
    /** @var \App\Models\Application\Income */
    $income = Income::factory()->withApplication()->create([
        'no_income_reason' => $noIncomeReason,
    ]);

    $this
        ->withResourceType('incomes')
        ->doRead($income->getKey())
        ->assertOk()
        ->assertFetchedOne($income)
        ->assertJsonSchema('schemas/income.show.json');
})->with('noIncomeReasonDataProvider');

it('sets valid reporting period enum values', function (?string $reportingPeriod): void {
    /** @var \App\Models\Application\Income */
    $income = Income::factory()->withApplication()->create([
        'reporting_period' => $reportingPeriod,
    ]);

    $this
        ->withResourceType('incomes')
        ->doRead($income->getKey())
        ->assertOk()
        ->assertFetchedOne($income)
        ->assertJsonSchema('schemas/income.show.json');
})->with('reportingPeriodDataProvider');

it('sets valid same industry enum values', function (?string $sameIndustry): void {
    /** @var \App\Models\Application\Income */
    $income = Income::factory()->withApplication()->create([
        'same_industry' => $sameIndustry,
    ]);

    $this
        ->withResourceType('incomes')
        ->doRead($income->getKey())
        ->assertOk()
        ->assertFetchedOne($income)
        ->assertJsonSchema('schemas/income.show.json');
})->with('sameIndustryDataProvider');

dataset('employmentJobStatusDataProvider', function () {
    yield 'Full-Time' => ['Full-Time'];

    yield 'Part-Time' => ['Part-Time'];

    yield 'Casual' => ['Casual'];

    yield 'Contract' => ['Contract'];

    yield 'Self-Employed - Sole-Trader' => ['Self-Employed - Sole-Trader'];

    yield 'Self-Employed - Company' => ['Self-Employed - Company'];

    yield 'Self-Employed - Other' => ['Self-Employed - Other'];

    yield 'Not Gainfully Employed' => ['Not Gainfully Employed'];

    yield 'Other Income' => ['Other Income'];

    yield 'Null' => [null];
});

dataset('employmentOnProbationDataProvider', function () {
    yield 'Yes' => ['Yes'];

    yield 'No' => ['No'];

    yield 'Null' => [null];
});

dataset('incomePeriodDataProvider', function () {
    yield 'Weekly' => ['Weekly'];

    yield 'Fortnightly' => ['Fortnightly'];

    yield 'Monthly' => ['Monthly'];

    yield 'Annual' => ['Annual'];

    yield 'Null' => [null];
});

dataset('incomeSituationProvider', function () {
    yield 'Current' => ['Current'];

    yield 'Secondary' => ['Secondary'];

    yield 'Previous' => ['Previous'];

    yield 'Null' => [null];
});

dataset('noIncomeReasonDataProvider', function () {
    yield 'Student' => ['Student'];

    yield 'Travel' => ['Travel'];

    yield 'Illness' => ['Illness'];

    yield 'Prison' => ['Prison'];

    yield 'Unpaid Maternity Leave' => ['Unpaid Maternity Leave'];

    yield 'Other Reason' => ['Other Reason'];

    yield 'Null' => [null];
});

dataset('reportingPeriodDataProvider', function () {
    yield 'Previous FY' => ['Previous FY'];

    yield 'Current FY YTD' => ['Current FY YTD'];

    yield 'Projected' => ['Projected'];

    yield 'Null' => [null];
});

dataset('sameIndustryDataProvider', function () {
    yield 'Yes' => ['Yes'];

    yield 'No' => ['No'];

    yield 'Null' => [null];
});
