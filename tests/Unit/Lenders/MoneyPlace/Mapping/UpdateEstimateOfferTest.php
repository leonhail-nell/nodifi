<?php

declare(strict_types=1);

use App\Lenders\Integrations\MoneyPlace\DataTransferObjects\UpdateEstimateOffer;
use App\Lenders\Integrations\MoneyPlace\Enum\AssetPurchaseType;
use App\Lenders\Integrations\MoneyPlace\Enum\Product;
use App\Models\Application\Purchase;
use App\Nodifi\Enum\Kinds\Purchase as PurchaseKind;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Enum\Values\PersonalLoanReason;
use App\Nodifi\Enum\Values\SaleType;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\Unit\Lenders\MoneyPlace\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-MoneyPlace', 'Lenders-MoneyPlace-Actions');

it('correctly sets estimate offer payload', function () {
    expect(
        UpdateEstimateOffer::fromApplication($this->traveler->getApplication())
            ->withPartnerCode('Nodifi')
            ->withId('37a105e3-682d-4688-9a59-f92d15d423ed')
            ->toArray()
    )->toMatchSnapshot();
});

it('correctly sets product', function (string $loanType, string $product) {
    $application = $this->traveler->getApplication();
    $application->loan->update([
        'loan_type' => $loanType,
    ]);

    $estimateOffer = UpdateEstimateOffer::fromApplication($application);

    EnumAssertions::assertSameEnum(Product::$product(), $estimateOffer->product);
})->with('productProvider');

it('sets the asset details to null when unsecured', function () {
    $application = $this->traveler->getApplication();
    $application->purchases()->delete();
    $application->loan->update([
        'loan_type' => (string) LoanType::unsecured(),
        'personal_loan_reason' => (string) PersonalLoanReason::homeImprovements(),
    ]);
    $estimateOffer = UpdateEstimateOffer::fromApplication($application);

    expect($estimateOffer->assetPurchaseType)->toBeNull();
    expect($estimateOffer->assetYear)->toBeNull();
});

it('correctly sets the asset details when secured', function () {
    $application = $this->traveler->getApplication();
    $application->loan->update([
        'sale_type' => (string) SaleType::dealer(),
        'loan_type' => (string) LoanType::assetFinance(),
        'personal_loan_reason' => null,
    ]);
    $application->purchases->first()->update([
        'kind_id' => (string) PurchaseKind::motorVehicle(),
        'year_of_manufacture' => 2021,
    ]);
    $estimateOffer = UpdateEstimateOffer::fromApplication($application);

    EnumAssertions::assertSameEnum(AssetPurchaseType::dealer(), $estimateOffer->assetPurchaseType);
    expect($estimateOffer->assetYear)->toBe(2021);
});

it('correctly sets asset year between 2000 2021', function (int $year, int $expected) {
    $application = $this->traveler->getApplication();
    $application->loan->update([
        'loan_type' => (string) LoanType::assetFinance(),
        'personal_loan_reason' => null,
    ]);
    $application->purchases->first()->update([
        'year_of_manufacture' => $year,
    ]);
    $estimateOffer = UpdateEstimateOffer::fromApplication($application);

    expect($estimateOffer->assetYear)->toBe($expected);
})->with('assetYearProvider');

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

    expect(UpdateEstimateOffer::fromApplication($application->fresh()))
        ->assetPurchaseType->toBe(AssetPurchaseType::dealer())
        ->assetYear->toBe(2019);
});

dataset('productProvider', function () {
    return [
        'Secured' => ['Asset Finance', 'secured'],
        'Unsecured' => ['Unsecured', 'unsecured'],
    ];
});

dataset('assetYearProvider', function () {
    return [
        '1996' => [1996, 2000],
        '2000' => [2000, 2000],
        '2015' => [2015, 2015],
        '2023' => [2023, 2021],
    ];
});
