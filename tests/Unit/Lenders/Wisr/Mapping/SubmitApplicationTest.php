<?php

declare(strict_types=1);

use App\Lenders\Integrations\Wisr\DataTransferObjects\SubmitApplication;
use App\Models\Application\Purchase;
use App\Nodifi\Enum\Values\Lookups\Wisr\LoanPurpose;
use App\Nodifi\Enum\Values\Lookups\Wisr\SaleType;
use App\Nodifi\Enum\Values\Lookups\Wisr\VehicleCondition;
use Tests\Unit\Lenders\Wisr\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-Wisr', 'Lenders-Wisr-Actions');

it('correctly sets loan purpose', function (string $loanType, string $purpose, string $expected) {
    $application = $this->traveler->getApplication();
    $application->loan->update([
        'loan_type' => $loanType,
        'personal_loan_reason' => $purpose,
    ]);

    expect(SubmitApplication::forRateEstimateOffer('test-offer-id', $application)->toArray()['loanPurpose'])->toBe($expected);
})->with('loanDataProvider');

it('excludes policy purchase', function () {
    $application = $this->traveler->getApplication();
    $application->purchases()->delete();

    $application->purchases()->save(
        Purchase::factory()->insurance()->create()
    );

    $application->purchases()->save(
        Purchase::factory()->motorVehicle()->make()
    );

    expect(SubmitApplication::forRateEstimateOffer('test-offer-id', $application)->securedAssetDetails)
        ->condition->toBe(VehicleCondition::used())
        ->registrationPlate->toBe('AA123Z')
        ->yearOfManufacture->toBe(2019)
        ->saleType->toBe(SaleType::dealer());
});

dataset('loanDataProvider', function () {
    return [
        'Secured' => ['Asset Finance', 'Motor or Leisure Vehicle', LoanPurpose::car()->value],
        'Unsecured' => ['Unsecured', 'Home Improvements', LoanPurpose::homeImprovements()->value],
        'Unsecured Travel' => ['Unsecured', 'Travel', LoanPurpose::holiday()->value],
        'Unsecured Furniture and Appliances' => ['Unsecured', 'Furniture and Appliances', LoanPurpose::homeContents()->value],
        'Unsecured Vehicle Repairs' => ['Unsecured', 'Vehicle Repairs', LoanPurpose::car()->value],
    ];
});
