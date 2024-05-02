<?php

declare(strict_types=1);

use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Calculators');

it('authenticates the download bas endpoint', function () {
    $this
        ->postJson(route('api.v2.calculators.business-activity-statement.download'))
        ->assertUnauthorized();
});

it('returns a download response', function () {
    Passport::actingAs($this->resolveActor('user'));

    $this
        ->postJson(route('api.v2.calculators.business-activity-statement.download'), [
            'name' => 'Happy Hogan',
            'description' => "This is a test of the ship's navigation computer.",
            'fiscalQuarters' => [
                [
                    'endDate' => '2022-06-30',
                    'totalSalesExGst' => '100000',
                    'gstOnSales' => '10000',
                    'totalPurchasesExGst' => '50000',
                    'gstOnPurchases' => '5000',
                    'adjustments' => '10000',
                    'salariesAndWages' => '12000',
                ],
                [
                    'endDate' => '2022-06-30',
                    'totalSalesExGst' => '100000',
                    'gstOnSales' => '10000',
                    'totalPurchasesExGst' => '50000',
                    'gstOnPurchases' => '5000',
                    'adjustments' => '10000',
                    'salariesAndWages' => '12000',
                ],
            ],
        ])
        ->assertOk()
        ->assertDownload();
})->skip(
    conditionOrMessage: getenv('GITHUB_ACTIONS') === 'true',
    message: 'should not run in CI due to issues with getting browsershot/puppeteer installed and runnable'
);

it('validates bas input data', function ($payload, $fields) {
    Passport::actingAs($this->resolveActor('user'));

    $this
        ->postJson(route('api.v2.calculators.business-activity-statement.download'), $payload)
        ->assertBadRequest()
        ->tap(fn ($response) => $this->assertEqualsCanonicalizing($fields, $response->json()['fields']));
})->with([
    'Bad characters' => [
        [
            'fiscalQuarters' => [
                [
                    'endDate' => '2022-06-30',
                    'totalSalesExGst' => 'abc',
                    'gstOnSales' => '10000',
                    'totalPurchasesExGst' => '50000',
                    'gstOnPurchases' => '5000',
                    'adjustments' => '10000',
                    'salariesAndWages' => '12000',
                ],
            ],
        ],
        ['fiscalQuarters.0.totalSalesExGst'],
    ],
]);
