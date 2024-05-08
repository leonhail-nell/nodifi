<?php

declare(strict_types=1);

use App\Calculators\Data\FinancialAnalysis\BusinessValueData;
use App\Calculators\FinancialScorecards\Controllers\CalculateIndicativeValuation;
use App\Models\Application\Application;
use App\Models\Application\Calculator;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class)
    ->group('Calculators');

describe(CalculateIndicativeValuation::class, function () {
    it('authorises calculation of indicative valuation', function () {
        $calculator = Calculator::factory()->financialScorecard()->create();

        postJson(route('api.v2.applications.forms.discovery.calculate-indicative-valuation', [
            'application' => $calculator->application,
            'calculator' => $calculator,
        ]), [
            'periods' => [
                [
                    'year' => '2021',
                    'ebitdaoMultiplier' => '5.0',
                ],
            ],
        ])->assertUnauthorized();
    });

    it('scopes indicative valuation calculation', function () {
        Passport::actingAs($user = test()->resolveActor('user'));

        $application = Application::factory()->owned($user)->create();
        $calculator = Calculator::factory()->financialScorecard()->create();

        postJson(route('api.v2.applications.forms.discovery.calculate-indicative-valuation', [
            'application' => $application,
            'calculator' => $calculator,
        ]), [
            'periods' => [
                [
                    'year' => '2021',
                    'ebitdaoMultiplier' => '5.0',
                ],
            ],
        ])->assertNotFound();
    });

    it('ensures we only access a financial scorecard calculator', function () {
        Passport::actingAs($user = test()->resolveActor('user'));

        $calculator = Calculator::factory()->for(Application::factory()->owned($user))->create();

        postJson(route('api.v2.applications.forms.discovery.calculate-indicative-valuation', [
            'application' => $calculator->application,
            'calculator' => $calculator,
        ]), [
            'periods' => [
                [
                    'year' => '2021',
                    'ebitdaoMultiplier' => '5.0',
                ],
            ],
        ])
            ->assertBadRequest()
            ->assertJsonFragment(['fields' => ['calculator']]);
    });

    it('calculates indicative valuation', function () {
        Passport::actingAs($user = test()->resolveActor('user'));

        $calculator = Calculator::factory()
            ->financialScorecard()
            ->for(Application::factory()->owned($user))
            ->create();

        postJson(route('api.v2.applications.forms.discovery.calculate-indicative-valuation', [
            'application' => $calculator->application,
            'calculator' => $calculator,
        ]), [
            'periods' => [
                [
                    'year' => '2021',
                    'ebitdaoMultiplier' => '5',
                ],
            ],
        ])
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect($response)
                ->toHaveDataStructure(BusinessValueData::class)
                ->and($response->json('data'))
                ->{0}->indicativeValuation->value->toEqual(3_507_720)
            );
    });
});
