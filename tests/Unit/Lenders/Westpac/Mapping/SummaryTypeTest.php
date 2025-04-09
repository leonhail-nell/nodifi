<?php

declare(strict_types=1);

use App\Lenders\Integrations\Westpac\DataTransferObjects\SummaryType;
use App\Models\Application\Application;
use App\Models\Application\Loan;
use App\Models\Application\Purchase;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
)->group('Lenders', 'Lenders-Mapping', 'Lenders-Westpac', 'Lenders-Westpac-Mapping');

it('excludes policy purchase', function () {
    $application = Application::factory()
        ->has(Loan::factory()->westpac())
        ->create();

    $application->purchases()->save(
        Purchase::factory()->insurance()->create()
    );

    $application->purchases()->save(
        Purchase::factory()->motorVehicle()->create()
    );

    expect(SummaryType::fromLoan($application->loan))
        ->totalCostOfGoods->toDecimal()->toBe('88296.00')
        ->totalDeposit->toDecimal()->toBe('10000.00')
        ->totalNetTradeIn->toDecimal()->toBe('15000.00');
});
