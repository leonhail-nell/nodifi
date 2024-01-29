<?php

declare(strict_types=1);

namespace Tests\Feature\Controllers\Api\Calculators;

use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Calculators');

describe('Calculate BAS Endpoint', function () {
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
                        'totalSalesExGst' => '100000.12',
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
        'Missing value' => [
            [
                'fiscalQuarters' => [
                    [
                        'endDate' => '2022-06-30',
                        'totalSalesExGst' => '100000',
                        'gstOnSales' => '10000',
                        'gstOnPurchases' => '5000',
                        'adjustments' => '10000',
                        'salariesAndWages' => '12000',
                    ],
                ],
            ],
            ['fiscalQuarters.0.totalPurchasesExGst'],
        ],
        'Bad date' => [
            [
                'fiscalQuarters' => [
                    [
                        'endDate' => '2022-06-77',
                        'totalSalesExGst' => '100000',
                        'gstOnSales' => '10000',
                        'totalPurchasesExGst' => '50000',
                        'gstOnPurchases' => '5000',
                        'adjustments' => '10000',
                        'salariesAndWages' => '12000',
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
                        'totalSalesExGst' => '100000',
                        'gstOnSales' => '10000',
                        'totalPurchasesExGst' => '10000001',
                        'gstOnPurchases' => '5000',
                        'adjustments' => '10000',
                        'salariesAndWages' => '12000',
                    ],
                ],
            ],
            ['fiscalQuarters.0.totalPurchasesExGst'],
        ],
        'Value too low' => [
            [
                'fiscalQuarters' => [
                    [
                        'endDate' => '2022-06-30',
                        'totalSalesExGst' => '-100000',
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
});
