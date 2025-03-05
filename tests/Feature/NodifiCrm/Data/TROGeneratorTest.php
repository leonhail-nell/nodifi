<?php

declare(strict_types=1);

use App\Enums\Applications\ProductType;
use App\Models\Application\Application;
use App\Models\Application\Calculator;
use App\NodifiCRM\Data\TROGenerator;
use Illuminate\Support\Facades\Cache;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('generates a report for all product types', function (ProductType $productType) {
    $application = Application::factory()
        ->has(Calculator::factory()->amortisation())
        ->withLoan([
            'product_type' => $productType,
        ])
        ->create();

    Cache::rememberForever("nodificrm.userId.{$application->owner_user_id}", fn () => '1234');

    expect(app(TROGenerator::class)->fromApplication($application))->toBeArray();
})
    ->with([
        'Chattel Mortgage' => [
            ProductType::ChattelMortgageSSA,
        ],
        'Consumer Loan' => [
            ProductType::ConsumerLoan,
        ],
        'Personal Loan' => [
            ProductType::PersonalLoan,
        ],
        '(Novated) Lease' => [
            ProductType::LeaseNovatedLease,
        ],
        'Rental Operating Lease' => [
            ProductType::RentalOperatingLease,
        ],
        'Business Funding' => [
            ProductType::BusinessFunding,
        ],
        'Insurance Premium Funding' => [
            ProductType::InsurancePremiumFunding,
        ],
    ]);
