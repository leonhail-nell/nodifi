<?php

declare(strict_types=1);

use App\Enums\Applications\ApplicationFormType;
use App\Enums\Applications\ProductType;
use App\Models\Application\Application;
use App\Nodifi\Enum\Values\LoanProduct;
use App\Nodifi\Enum\Values\LoanType;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)->group('Calculators', 'AmortisationCalculator');

/**
 * @param  (callable(): \App\Nodifi\Enum\Values\LoanType)  $loanType
 */
it('maps amortisation calculator type to loan type', function (
    ?ProductType $calculatorType,
    callable $loanType,
) {
    expect($calculatorType)->toLoanType()->toBe($loanType());
})->with([
    'Chattel Mortgage' => [
        ProductType::ChattelMortgageSSA,
        fn () => LoanType::assetFinance(),
    ],
    'Consumer Loan' => [
        ProductType::ConsumerLoan,
        fn () => LoanType::assetFinance(),
    ],
    'Personal Loan' => [
        ProductType::PersonalLoan,
        fn () => LoanType::unsecured(),
    ],
    '(Novated) Lease' => [
        ProductType::LeaseNovatedLease,
        fn () => LoanType::assetFinance(),
    ],
    'Rental Operating Lease' => [
        ProductType::RentalOperatingLease,
        fn () => LoanType::assetFinance(),
    ],
    'Business Funding' => [
        ProductType::BusinessFunding,
        fn () => LoanType::unsecured(),
    ],
    'Insurance Premium Funding' => [
        ProductType::InsurancePremiumFunding,
        fn () => LoanType::unsecured(),
    ],
]);

it('can resolve a default for all application types', function () {
    $individual = Application::factory()->consumerIndividual()->create();
    $individualCommercial = Application::factory()->commercialSoleTrader()->create();
    $business = Application::factory()->commercialEntity()->create();
    $commercial = Application::factory()->commercialLending()->create();
    $noStructure = Application::factory()->create();

    expect(ProductType::defaultForApplication($individual))->toBe(ProductType::ConsumerLoan);
    expect(ProductType::defaultForApplication($individualCommercial))->toBe(ProductType::ChattelMortgageSSA);
    expect(ProductType::defaultForApplication($business))->toBe(ProductType::ChattelMortgageSSA);
    expect(ProductType::defaultForApplication($commercial))->toBeNull();
    expect(ProductType::defaultForApplication($noStructure))->toBeNull();
});

it('resolves valid product types a application type and whether for business use', function () {
    expect(ProductType::validFor(
        applicationFormType: ApplicationFormType::Individual,
        isForBusinessUse: false,
    ))->toEqual([
        ProductType::ConsumerLoan,
        ProductType::PersonalLoan,
    ]);

    expect(ProductType::validFor(
        applicationFormType: ApplicationFormType::Individual,
        isForBusinessUse: true,
    ))->toEqual([
        ProductType::ChattelMortgageSSA,
        ProductType::RentalOperatingLease,
        ProductType::BusinessFunding,
        ProductType::InsurancePremiumFunding,
        ProductType::LeaseNovatedLease,
    ]);

    expect(ProductType::validFor(
        applicationFormType: ApplicationFormType::Business,
        isForBusinessUse: true,
    ))->toEqual([
        ProductType::ChattelMortgageSSA,
        ProductType::RentalOperatingLease,
        ProductType::BusinessFunding,
        ProductType::InsurancePremiumFunding,
        ProductType::LeaseNovatedLease,
    ]);

    expect(ProductType::validFor(
        applicationFormType: ApplicationFormType::Commercial,
        isForBusinessUse: true,
    ))->toEqual([]);

    expect(ProductType::validFor(
        applicationFormType: ApplicationFormType::Commercial,
        isForBusinessUse: false,
    ))->toEqual([]);

    expect(ProductType::validFor(
        applicationFormType: null,
        isForBusinessUse: true,
    ))->toEqual([]);

    expect(ProductType::validFor(
        applicationFormType: null,
        isForBusinessUse: false,
    ))->toEqual([]);
});

it('resolves valid product types for an application', function () {
    $individual = Application::factory()->consumerIndividual()->create();
    $individualCommercial = Application::factory()->commercialSoleTrader()->create();
    $business = Application::factory()->commercialEntity()->create();
    $commercial = Application::factory()->commercialLending()->create();
    $noStructure = Application::factory()->create();

    expect(ProductType::validForApplication($individual))->toEqual([
        ProductType::ConsumerLoan,
        ProductType::PersonalLoan,
    ]);
    expect(ProductType::validForApplication($individualCommercial))->toEqual([
        ProductType::ChattelMortgageSSA,
        ProductType::RentalOperatingLease,
        ProductType::BusinessFunding,
        ProductType::InsurancePremiumFunding,
        ProductType::LeaseNovatedLease,
    ]);
    expect(ProductType::validForApplication($business))->toEqual([
        ProductType::ChattelMortgageSSA,
        ProductType::RentalOperatingLease,
        ProductType::BusinessFunding,
        ProductType::InsurancePremiumFunding,
        ProductType::LeaseNovatedLease,
    ]);
    expect(ProductType::validForApplication($commercial))->toEqual([]);
    expect(ProductType::validForApplication($noStructure))->toEqual([]);
});

it('returns whether a product type is for business purposes', function (
    ProductType $productType,
    bool $isForBusinessPurposes,
) {
    expect($productType)->isForBusinessPurposes()->toBe($isForBusinessPurposes);
})->with([
    'Chattel Mortgage' => [
        ProductType::ChattelMortgageSSA,
        true,
    ],
    'Consumer Loan' => [
        ProductType::ConsumerLoan,
        false,
    ],
    'Personal Loan' => [
        ProductType::PersonalLoan,
        false,
    ],
    '(Novated) Lease' => [
        ProductType::LeaseNovatedLease,
        true,
    ],
    'Rental Operating Lease' => [
        ProductType::RentalOperatingLease,
        true,
    ],
    'Business Funding' => [
        ProductType::BusinessFunding,
        true,
    ],
    'Insurance Premium Funding' => [
        ProductType::InsurancePremiumFunding,
        true,
    ],
]);

it('identifies which product type from loan product', function (
    ?LoanProduct $loanProduct,
    ?ProductType $productType,
) {
    expect(ProductType::fromLoanProduct($loanProduct))->toBe($productType);
})->with([
    'Consumer Asset' => [
        fn () => LoanProduct::consumerAsset(),
        fn () => ProductType::ConsumerLoan,
    ],
    'Commercial Asset' => [
        fn () => LoanProduct::commercialAsset(),
        fn () => ProductType::ChattelMortgageSSA,
    ],
    'Consumer Unsecured' => [
        fn () => LoanProduct::consumerUnsecured(),
        fn () => ProductType::PersonalLoan,
    ],
    'Null Value' => [
        null,
        null,
    ],
]);
