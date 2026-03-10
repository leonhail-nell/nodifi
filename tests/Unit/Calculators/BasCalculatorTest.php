<?php

declare(strict_types=1);

namespace Tests\Unit\Calculators;

use App\Calculators\BusinessActivityStatements\BusinessActivityStatement;
use App\Calculators\BusinessActivityStatements\Data\BasCalculatorInput;
use App\Calculators\BusinessActivityStatements\Data\FiscalQuarter;
use App\Nodifi\Money\Money;
use Illuminate\Support\Facades\Date;
use Spatie\LaravelData\DataCollection;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Calculators');

it('calculates the correct values', function (BasCalculatorInput $input) {
    $calculator = app(BusinessActivityStatement::class);

    expect($calculator($input))->toMatchSnapshot();
})->with([
    'One Quarter' => [fn () => new BasCalculatorInput(
        name: 'Happy Hogan',
        description: "This is a test of the ship's navigation computer.",
        fiscalQuarters: FiscalQuarter::collect([
            new FiscalQuarter(
                endDate: Date::parse('2022-06-30'),
                totalSalesExGst: Money::make(100000),
                gstOnSales: Money::make(10000),
                totalPurchasesExGst: Money::make(50000),
                gstOnPurchases: Money::make(5000),
                adjustments: Money::make(10000),
                salariesAndWages: Money::make(12000),
            ),
        ], DataCollection::class)
    )],
    'Negative Adjustment' => [fn () => new BasCalculatorInput(
        name: 'Happy Hogan',
        description: "This is a test of the ship's navigation computer.",
        fiscalQuarters: FiscalQuarter::collect([
            new FiscalQuarter(
                endDate: Date::parse('2022-06-30'),
                totalSalesExGst: Money::make(100000),
                gstOnSales: Money::make(10000),
                totalPurchasesExGst: Money::make(50000),
                gstOnPurchases: Money::make(5000),
                adjustments: Money::make(-10000),
                salariesAndWages: Money::make(12000),
            ),
        ], DataCollection::class)
    )],
    'Zeroes' => [fn () => new BasCalculatorInput(
        name: 'Happy Hogan',
        description: "This is a test of the ship's navigation computer.",
        fiscalQuarters: FiscalQuarter::collect([
            new FiscalQuarter(
                endDate: Date::parse('2022-06-30'),
                totalSalesExGst: Money::make(0),
                gstOnSales: Money::make(0),
                totalPurchasesExGst: Money::make(0),
                gstOnPurchases: Money::make(0),
                adjustments: Money::make(0),
                salariesAndWages: Money::make(0),
            ),
        ], DataCollection::class)
    )],
    'Four Quarters' => [fn () => new BasCalculatorInput(
        name: 'Happy Hogan',
        description: "This is a test of the ship's navigation computer.",
        fiscalQuarters: FiscalQuarter::collect([
            new FiscalQuarter(
                endDate: Date::parse('2022-06-30'),
                totalSalesExGst: Money::make(100000),
                gstOnSales: Money::make(10000),
                totalPurchasesExGst: Money::make(50000),
                gstOnPurchases: Money::make(5000),
                adjustments: Money::make(10000),
                salariesAndWages: Money::make(12000),
            ),
            new FiscalQuarter(
                endDate: Date::parse('2022-06-30'),
                totalSalesExGst: Money::make(100000),
                gstOnSales: Money::make(10000),
                totalPurchasesExGst: Money::make(50000),
                gstOnPurchases: Money::make(5000),
                adjustments: Money::make(10000),
                salariesAndWages: Money::make(12000),
            ),
            new FiscalQuarter(
                endDate: Date::parse('2022-06-30'),
                totalSalesExGst: Money::make(100000),
                gstOnSales: Money::make(10000),
                totalPurchasesExGst: Money::make(50000),
                gstOnPurchases: Money::make(5000),
                adjustments: Money::make(10000),
                salariesAndWages: Money::make(12000),
            ),
            new FiscalQuarter(
                endDate: Date::parse('2022-06-30'),
                totalSalesExGst: Money::make(100000),
                gstOnSales: Money::make(10000),
                totalPurchasesExGst: Money::make(50000),
                gstOnPurchases: Money::make(5000),
                adjustments: Money::make(10000),
                salariesAndWages: Money::make(12000),
            ),
        ], DataCollection::class)
    )],
]);
