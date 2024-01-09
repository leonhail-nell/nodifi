<?php

use App\Lenders\Integrations\Wisr\DataTransferObjects\RateEstimate;
use App\Lenders\Integrations\Wisr\DataTransferObjects\SecuredAssetDetails;
use App\Lenders\Integrations\Wisr\DataTransferObjects\SubmitApplication;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Enum\Values\Lookups\Wisr\SaleType;
use App\Nodifi\Enum\Values\Lookups\Wisr\VehicleCondition;
use App\Nodifi\Enum\Values\SaleType as NodifiSaleType;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\Unit\Lenders\Wisr\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-Wisr', 'Lenders-Wisr-Actions');

it('correctly maps secured asset details', function () {
    $application = $this->traveler->getApplication();

    $securedAsset = SecuredAssetDetails::fromModel($application->purchases->first());

    expect($securedAsset->toArray())->toMatchSnapshot();
});

it('handles null secured asset details', function () {
    $application = $this->traveler->getApplication();
    $application->loan->update([
        'loan_type' => (string) LoanType::unsecured(),
    ]);

    expect(RateEstimate::fromModel($application)->securedAssetDetails)->toBeNull();
    expect(SubmitApplication::forRateEstimateOffer('testing', $application)->securedAssetDetails)->toBeNull();
});

it('handles empty secured asset object when unsecured loan', function () {
    $application = $this->traveler->getApplication();
    $application->loan->update([
        'loan_type' => (string) LoanType::unsecured(),
        'sale_type' => null,
    ]);
    $application->purchases()->first()->update([
        'year_of_manufacture' => null,
        'vendor_known' => null,
        'odometer' => null,
        'vin' => null,
        'registration_number' => null,
        'registration_state' => null,
    ]);

    tap(SecuredAssetDetails::fromModel($application->purchases->first()), function (SecuredAssetDetails $asset) {
        expect($asset->approximateAge)->toBe(0);

        expect($asset->odometerReading)->toBeNull();
        expect($asset->registrationPlate)->toBeNull();
        expect($asset->registrationState)->toBeNull();
        expect($asset->saleType)->toBeNull();
        expect($asset->vin)->toBeNull();
        expect($asset->yearOfManufacture)->toBeNull();

        expect($asset->isKnown)->toBeFalse();

        expect($asset->toArray()['registrationState'])->toBeNull();

        EnumAssertions::assertSameEnum(VehicleCondition::used(), $asset->condition);
    });
});

it('computes approxiamte age correctly', function (int $yearOfManufacture, int $expected) {
    $application = $this->traveler->getApplication();
    $application->purchases()->first()->update([
        'year_of_manufacture' => $yearOfManufacture,
    ]);

    $securedAsset = SecuredAssetDetails::fromModel($application->purchases->first());

    tap($securedAsset->toArray(), function (array $serialised) use ($yearOfManufacture, $expected) {
        expect($serialised['yearOfManufacture'])->toEqual($yearOfManufacture);
        expect($serialised['approximateAge'])->toEqual($expected);
    });
})->with('yearOfManufactureProvider');

it('maps the sale type correctly', function () {
    $application = $this->traveler->getApplication();
    $application->loan->update([
        'sale_type' => (string) NodifiSaleType::privateSale(),
    ]);

    expect(SecuredAssetDetails::fromModel($application->purchases->first())->saleType->value)->toBe(SaleType::private()->value);
});

dataset('yearOfManufactureProvider', function () {
    return [
        '2012' => [2012, 11],
        '2003' => [2003, 20],
        '2022' => [2022, 1],
        '0' => [0, 22],
    ];
});
