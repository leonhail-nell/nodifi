<?php

declare(strict_types=1);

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

    it('validates bas input data', function () {
        Passport::actingAs($this->resolveActor('user'));

        $this->postJson(
            route('api.v2.calculators.business-activity-statement'),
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
            ])
            ->assertUnprocessable()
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

    it('handles an empty name and description', function () {
        Passport::actingAs($this->resolveActor('user'));

        $this->postJson(
            route('api.v2.calculators.business-activity-statement'),
            [
                'name' => '',
                'description' => '',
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
                ],
            ])
            ->assertOk()
            ->tap(fn ($response) => expect($response)->toMatchSnapshot());
    });
});
