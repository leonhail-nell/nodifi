<?php

declare(strict_types=1);

use App\Calculators\Enums\FinancialScorecardImportCategory;
use App\Calculators\FinancialScorecards\Enums\DataType;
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
                    'months' => '2',
                    'type' => DataType::Draft->value,
                    'scorecardCategory' => FinancialScorecardImportCategory::OperatingRevenue->value,
                    'value' => 555,
                ],
                [
                    'year' => '2023',
                    'months' => '4',
                    'type' => DataType::Lodged->value,
                    'scorecardCategory' => FinancialScorecardImportCategory::OperatingRevenue->value,
                    'value' => 111,
                ],
                [
                    'year' => '2024',
                    'months' => '6',
                    'type' => DataType::Interim->value,
                    'scorecardCategory' => FinancialScorecardImportCategory::OperatingRevenue->value,
                    'value' => 222,
                ],
                [
                    'year' => '2024',
                    'months' => '6',
                    'type' => DataType::Interim->value,
                    'scorecardCategory' => FinancialScorecardImportCategory::LoansCurrent->value,
                    'value' => 333,
                ],
                [
                    'year' => '2026',
                    'months' => '12',
                    'type' => DataType::Finalised->value,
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
            ->periods->{0}->numberOfMonths->toBe('4')
            ->periods->{0}->dataType->toBe(DataType::Lodged->value)
            ->periods->{0}->operatingRevenue->value->toBe('111.00')
            ->periods->{1}->year->toBe('2024')
            ->periods->{1}->numberOfMonths->toBe('6')
            ->periods->{1}->dataType->toBe(DataType::Interim->value)
            ->periods->{1}->operatingRevenue->value->toBe('222.00')
            ->periods->{1}->lending->currentLoans->value->toBe('333.00')
            ->periods->{2}->year->toBe('2026')
            ->periods->{2}->numberOfMonths->toBe('12')
            ->periods->{2}->dataType->toBe(DataType::Finalised->value)
            ->periods->{2}->lending->currentLoans->value->toBe('444.00')
            ->collectedPeriods->toHaveCount(4)
            ->collectedPeriods->{'1982'}->year->toBe('1982')
            ->collectedPeriods->{'1982'}->numberOfMonths->toBe('2')
            ->collectedPeriods->{'1982'}->dataType->toBe(DataType::Draft->value)
            ->collectedPeriods->{'1982'}->operatingRevenue->value->toBe('555.00')
        );
});
