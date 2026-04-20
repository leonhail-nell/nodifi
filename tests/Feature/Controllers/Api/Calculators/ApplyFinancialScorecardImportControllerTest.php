<?php

declare(strict_types=1);

use App\Calculators\Enums\FinancialScorecardImportCategory;
use App\Models\Application\Application;
use App\Models\Application\Calculator;
use App\User;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;

uses(TenantedTestCase::class);

it('requires mapping to be present', function () {
    $user = User::factory()->create();

    $application = Application::factory()->owned($user)->create();

    $scorecard = Calculator::factory()->financialScorecard()->create([
        'application_id' => $application->id,
    ]);

    actingAs($user)
        ->postJson(route('api.v2.applications.forms.discovery.apply-financial-scorecard-import', [
            'application' => $application->guid,
            'calculator' => $scorecard->id,
        ]), [])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['mapping']);
});

it('returns no content with a valid payload', function () {
    $user = User::factory()->create();

    $application = Application::factory()->owned($user)->create();

    $scorecard = Calculator::factory()->financialScorecard()->create([
        'application_id' => $application->id,
    ]);

    actingAs($user)
        ->postJson(route('api.v2.applications.forms.discovery.apply-financial-scorecard-import', [
            'application' => $application->guid,
            'calculator' => $scorecard->id,
        ]), [
            'mapping' => [
                [
                    'year' => '1982',
                    'scorecardCategory' => FinancialScorecardImportCategory::OperatingRevenue->value,
                    'value' => 555,
                ],
                [
                    'year' => '2023',
                    'scorecardCategory' => FinancialScorecardImportCategory::OperatingRevenue->value,
                    'value' => 111,
                ],
                [
                    'year' => '2024',
                    'scorecardCategory' => FinancialScorecardImportCategory::OperatingRevenue->value,
                    'value' => 222,
                ],
                [
                    'year' => '2024',
                    'scorecardCategory' => FinancialScorecardImportCategory::LoansCurrent->value,
                    'value' => 333,
                ],
                [
                    'year' => '2026',
                    'scorecardCategory' => FinancialScorecardImportCategory::LoansCurrent->value,
                    'value' => 444,
                ],
            ],
        ])
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->toYear->toBe('2026')
            ->numberOfPeriods->toBe('4')
            ->periods->toHaveCount(3)
            ->periods->{0}->year->toBe('2023')
            ->periods->{0}->operatingRevenue->value->toBe('111.00')
            ->periods->{1}->year->toBe('2024')
            ->periods->{1}->operatingRevenue->value->toBe('222.00')
            ->periods->{1}->lending->currentLoans->value->toBe('333.00')
            ->periods->{2}->year->toBe('2026')
            ->periods->{2}->lending->currentLoans->value->toBe('444.00')
            ->collectedPeriods->toHaveCount(4)
            ->collectedPeriods->{0}->year->toBe('1982')
            ->collectedPeriods->{0}->operatingRevenue->value->toBe('555.00')
        );
});
