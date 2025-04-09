<?php

declare(strict_types=1);

use App\Lenders\Integrations\MoneyPlace\DataTransferObjects\RunQuote;
use App\Lenders\Integrations\MoneyPlace\Enum\AssetPurchaseType;
use App\Lenders\Integrations\MoneyPlace\Enum\Purpose;
use App\Models\Application\Purchase;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Enum\Values\SaleType;
use Tests\Unit\Lenders\MoneyPlace\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-MoneyPlace', 'Lenders-MoneyPlace-Actions');

it('excludes policy purchase', function () {
    $application = $this->traveler->getApplication();
    $application->loan->update([
        'loan_type' => LoanType::assetFinance()->value,
        'sale_type' => SaleType::dealer()->value,
    ]);
    $application->purchases()->delete();

    $application->purchases()->save(
        Purchase::factory()->insurance()->create()
    );

    $application->purchases()->save(
        Purchase::factory()->motorVehicle()->make()
    );

    expect(RunQuote::fromApplication($application->fresh()))
        ->assetPurchaseType->toBe(AssetPurchaseType::dealer())
        ->purpose->toBe(Purpose::usedCar())
        ->assetYear->toBe(2019);
});
