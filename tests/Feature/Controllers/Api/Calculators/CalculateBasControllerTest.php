<?php

declare(strict_types=1);

namespace Tests\Feature\Controllers\Api\Calculators;

use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Calculators');

it('authenticates the bas endpoint', function () {
    $this
        ->postJson(route('api.v2.calculators.business-activity-statement'))
        ->assertUnauthorized();
});

it('returns bas output data', function () {
    Passport::actingAs($this->resolveActor('user'));

    $this
        ->postJson(route('api.v2.calculators.business-activity-statement'), [
            'name' => 'Happy Hogan',
            'description' => "This is a test of the ship's navigation computer.",
            'fiscalQuarters' => [
                [
                    'endDate' => '2022-06-30',
                    'totalSales' => '100000.25',
                    'totalSalesIncludesGst' => true,
                    'totalPurchases' => '50000.25',
                    'totalPurchasesIncludesGst' => false,
                    'adjustments' => '10000.50',
                    'salariesAndWages' => '12000.50',
                ],
                [
                    'endDate' => '2022-09-30',
                    'totalSales' => '150000.25',
                    'totalSalesIncludesGst' => false,
                    'totalPurchases' => '25000.25',
                    'totalPurchasesIncludesGst' => true,
                    'adjustments' => '2000.50',
                    'salariesAndWages' => '17000.50',
                ],
            ],
        ])
        ->assertOk()
        ->tap(fn ($response) => expect($response)->toMatchSnapshot());
});

it('validates bas input data', function ($payload, $fields) {
    Passport::actingAs($this->resolveActor('user'));

    $this
        ->postJson(route('api.v2.calculators.business-activity-statement'), $payload)
        ->assertBadRequest()
        ->tap(fn ($response) => $this->assertEqualsCanonicalizing($fields, $response->json()['fields']));
})->with([
    'Bad decimal value' => [
        [
            'fiscalQuarters' => [
                [
                    'endDate' => '2022-06-30',
                    'totalSales' => '100000.251',
                    'totalSalesIncludesGst' => true,
                    'totalPurchases' => '50000.25',
                    'totalPurchasesIncludesGst' => false,
                    'adjustments' => '10000.50',
                    'salariesAndWages' => '12000.50',
                ],
            ],
        ],
        ['fiscalQuarters.0.totalSales'],
    ],
    'Missing value' => [
        [
            'fiscalQuarters' => [
                [
                    'endDate' => '2022-06-30',
                    'totalSales' => '100000.25',
                    'totalSalesIncludesGst' => true,
                    'totalPurchasesIncludesGst' => false,
                    'adjustments' => '10000.50',
                    'salariesAndWages' => '12000.50',
                ],
            ],
        ],
        ['fiscalQuarters.0.totalPurchases'],
    ],
    'Bad date' => [
        [
            'fiscalQuarters' => [
                [
                    'endDate' => '30 Jun 2022',
                    'totalSales' => '100000.25',
                    'totalSalesIncludesGst' => true,
                    'totalPurchases' => '50000.25',
                    'totalPurchasesIncludesGst' => false,
                    'adjustments' => '10000.50',
                    'salariesAndWages' => '12000.50',
                ],
            ],
        ],
        ['fiscalQuarters.0.endDate'],
    ],
    'Value too big' => [
        [
            'fiscalQuarters' => [
                [
                    'endDate' => '2022-06-30',
                    'totalSales' => '100000.25',
                    'totalSalesIncludesGst' => true,
                    'totalPurchases' => '10000000.25',
                    'totalPurchasesIncludesGst' => false,
                    'adjustments' => '10000.50',
                    'salariesAndWages' => '12000.50',
                ],
            ],
        ],
        ['fiscalQuarters.0.totalPurchases'],
    ],
    'Value too low' => [
        [
            'fiscalQuarters' => [
                [
                    'endDate' => '2022-06-30',
                    'totalSales' => '100000.25',
                    'totalSalesIncludesGst' => true,
                    'totalPurchases' => '10000000.00',
                    'totalPurchasesIncludesGst' => false,
                    'adjustments' => '-1.00',
                    'salariesAndWages' => '12000.50',
                ],
            ],
        ],
        ['fiscalQuarters.0.adjustments'],
    ],
]);
