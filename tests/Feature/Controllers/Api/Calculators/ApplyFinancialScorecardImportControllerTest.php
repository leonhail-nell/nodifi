<?php

declare(strict_types=1);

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
                    'scorecardCategory' => 'Operating Revenue',
                    'value' => 555,
                ],
                [
                    'year' => '2023',
                    'scorecardCategory' => 'Operating Revenue',
                    'value' => 111,
                ],
                [
                    'year' => '2024',
                    'scorecardCategory' => 'Operating Revenue',
                    'value' => 222,
                ],
                [
                    'year' => '2024',
                    'scorecardCategory' => 'Loans - Current',
                    'value' => 333,
                ],
                [
                    'year' => '2026',
                    'scorecardCategory' => 'Loans - Current',
                    'value' => 444,
                ],
            ],
        ])
        ->assertNoContent();
});
