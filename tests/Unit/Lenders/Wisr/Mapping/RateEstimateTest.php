<?php

declare(strict_types=1);

use App\Lenders\Integrations\Wisr\DataTransferObjects\RateEstimate;
use App\Models\Application\Purchase;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Enum\Values\Lookups\Wisr\SaleType;
use Tests\Unit\Lenders\Wisr\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-Wisr', 'Lenders-Wisr-Actions');

it('correctly sets loan purpose', function (string $loanType, string $purpose, string $expected) {
    $application = $this->traveler->getApplication();
    $application->loan->update([
        'loan_type' => $loanType,
        'personal_loan_reason' => $purpose,
    ]);

    expect(RateEstimate::fromModel($application)->toArray()['loanPurpose'])->toBe($expected);
})->with('loanDataProvider');

it('returns null secured asset details when app is unsecured', function () {
    $application = $this->traveler->getApplication();
    $application->loan->update([
        'loan_type' => 'Unsecured',
    ]);

    expect(RateEstimate::fromModel($application)->toArray()['securedAssetDetails'])->toBeNull();
});

it('correctly sets rate discount within allowed numbers', function (float $discount, float $expected) {
    $application = $this->traveler->getApplication();
    $application->loan->update([
        'customer_discount_rate' => $discount,
    ]);

    expect(RateEstimate::fromModel($application)->rateDiscount)
        ->toBeFloat()
        ->toBe($expected);
})->with('discountProvider');

it('excludes policy purchase', function () {
    $application = $this->traveler->getApplication();
    $application->loan->update([
        'loan_type' => LoanType::assetFinance()->value,
    ]);
    $application->purchases()->delete();

    $application->purchases()->save(
        Purchase::factory()->insurance()->create()
    );

    $application->purchases()->save(
        Purchase::factory()->motorVehicle()->make()
    );

    expect(RateEstimate::fromModel($application)->securedAssetDetails)
        ->registrationPlate->toBe('AA123Z')
        ->saleType->toBe(SaleType::dealer())
        ->yearOfManufacture->toBe(2019)
        ->registrationPlate->toBe('AA123Z');
});

dataset('loanDataProvider', function () {
    return [
        'Secured' => ['Asset Finance', 'Motor or Leisure Vehicle', 'car'],
        'Unsecured' => ['Unsecured', 'Home Improvements', 'home-improvements'],
        'Unsecured - Vehicle Repairs' => ['Unsecured', 'Vehicle Repairs', 'car'],
    ];
});

dataset('discountProvider', function () {
    return [
        'within allowed numbers' => [1.75, 1.75],
        'in-between allowed numbers' => [1.6, 1.5],
        'more than 2.0' => [5.5, 2.0],
    ];
});
