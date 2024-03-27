<?php

declare(strict_types=1);

namespace Tests\Feature\Documents;

use App\Calculators\Data\Bas\BasCalculatorOutput;
use App\Calculators\Data\Bas\QuarterlyTotals;
use App\Calculators\Data\Bas\Totals;
use App\Documents\BusinessActivityStatement;
use App\Documents\Documents;
use App\Nodifi\Money\Money;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Storage;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Documents', 'Calculators');

it('generates a business activity statement', function () {
    Storage::fake();
    Date::setTestNow('2024-01-01');

    $document = new BusinessActivityStatement(
        name: 'Company Name Pty Ltd',
        description: 'Description ... Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nunc eu eros at urna consequat consectetur id vitae erat. Praesent eget diam non felis dignissim pellentesque vel nec tortor.',
        calculations: new BasCalculatorOutput(
            quarterlyTotals: QuarterlyTotals::collection([
                new QuarterlyTotals(
                    endDate: Date::now(),
                    totalSalesExGst: Money::make(100000),
                    gstOnSales: Money::make(1000),
                    salesIncGst: Money::make(99000),
                    totalPurchasesExGst: Money::make(200000),
                    gstOnPurchases: Money::make(2000),
                    purchasesIncGst: Money::make(199000),
                    adjustments: Money::make(2000),
                    salariesAndWages: Money::make(40000),
                    totalExpensesExGst: Money::make(100000),
                    basProfit: Money::make(99000)
                ),
                new QuarterlyTotals(
                    endDate: Date::now(),
                    totalSalesExGst: Money::make(100000),
                    gstOnSales: Money::make(1000),
                    salesIncGst: Money::make(99000),
                    totalPurchasesExGst: Money::make(200000),
                    gstOnPurchases: Money::make(2000),
                    purchasesIncGst: Money::make(199000),
                    adjustments: Money::make(2000),
                    salariesAndWages: Money::make(40000),
                    totalExpensesExGst: Money::make(100000),
                    basProfit: Money::make(99000)
                ),
                new QuarterlyTotals(
                    endDate: Date::now(),
                    totalSalesExGst: Money::make(100000),
                    gstOnSales: Money::make(1000),
                    salesIncGst: Money::make(99000),
                    totalPurchasesExGst: Money::make(200000),
                    gstOnPurchases: Money::make(2000),
                    purchasesIncGst: Money::make(199000),
                    adjustments: Money::make(2000),
                    salariesAndWages: Money::make(40000),
                    totalExpensesExGst: Money::make(100000),
                    basProfit: Money::make(99000)
                ),
                new QuarterlyTotals(
                    endDate: Date::now(),
                    totalSalesExGst: Money::make(100000),
                    gstOnSales: Money::make(1000),
                    salesIncGst: Money::make(99000),
                    totalPurchasesExGst: Money::make(200000),
                    gstOnPurchases: Money::make(2000),
                    purchasesIncGst: Money::make(199000),
                    adjustments: Money::make(2000),
                    salariesAndWages: Money::make(40000),
                    totalExpensesExGst: Money::make(100000),
                    basProfit: Money::make(99000)
                ),
            ]),
            totals: new Totals(
                totalSalesExGst: Money::make(100000),
                gstOnSales: Money::make(1000),
                salesIncGst: Money::make(99000),
                totalPurchasesExGst: Money::make(200000),
                gstOnPurchases: Money::make(2000),
                purchasesIncGst: Money::make(199000),
                adjustments: Money::make(2000),
                salariesAndWages: Money::make(40000),
                totalExpensesExGst: Money::make(100000),
                basProfit: Money::make(99000)
            )
        )
    );

    $documents = app(Documents::class);
    $documents->generatePdf($document)
        ->save('Test Business Activity Statement.pdf');

    expect($document->data())->toMatchSnapshot();
    expect($documents->content())->not()->toBeEmpty();
    Storage::assertExists('Test Business Activity Statement.pdf');
});
