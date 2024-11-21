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
    conditionOrMessage: fn () => getenv('GITHUB_ACTIONS') === 'true' || config('puppeteer.skip_pdf_generation') === true,
    message: 'should not run in CI due to issues with getting browsershot/puppeteer installed and runnable, or explicitly skipped'
);

it('validates bas input data', function () {
    Passport::actingAs($this->resolveActor('user'));

    $this->postJson(
        route('api.v2.calculators.business-activity-statement.download'),
        [
            'fiscalQuarters' => [
                [
                    'endDate' => '2sdsa0',
                    'totalSalesExGst' => 'abc',
                    'gstOnSales' => '1aa000',
                    'totalPurchasesExGst' => '500d00',
                    'gstOnPurchases' => '50xx00',
                    'adjustments' => '100sda00',
                    'salariesAndWages' => '11d2000',
                ],
            ],
        ]
    )->assertUnprocessable()
        ->assertValidationFields(
            'fiscalQuarters.0.endDate',
            'fiscalQuarters.0.totalSalesExGst',
            'fiscalQuarters.0.gstOnSales',
            'fiscalQuarters.0.totalPurchasesExGst',
            'fiscalQuarters.0.gstOnPurchases',
            'fiscalQuarters.0.adjustments',
            'fiscalQuarters.0.salariesAndWages',
        );
});
