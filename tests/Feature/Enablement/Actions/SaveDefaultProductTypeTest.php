<?php

declare(strict_types=1);

use App\Enablement\Actions\SaveDefaultProductType;
use App\Enums\Applications\ProductType;
use App\Models\Application\Application;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('noop when there is no loan', function () {
    $application = Application::factory()->create();

    expect((new SaveDefaultProductType())->__invoke($application))
        ->loan->toBeNull();
});

it('noop if the application loan already has a valid product type', function () {
    $application = Application::factory()
        ->commercialSoleTrader()
        ->create();

    $application->loan->update([
        'product_type' => ProductType::BusinessFunding,
    ]);

    expect((new SaveDefaultProductType())->__invoke($application))
        ->refresh()
        ->loan->product_type->toBe(ProductType::BusinessFunding);
});

it('saves a default product type for the application if the current value is null', function () {
    $application = Application::factory()
        ->commercialSoleTrader()
        ->create();

    $application->loan->update([
        'product_type' => null,
    ]);

    expect((new SaveDefaultProductType())->__invoke($application))
        ->refresh()
        ->loan->product_type->toBe(ProductType::ChattelMortgageSSA);
});

it('saves a default product type for the application if the current value is invalid', function () {
    $application = Application::factory()
        ->commercialSoleTrader()
        ->create();

    $application->loan->update([
        'product_type' => ProductType::PersonalLoan,
    ]);

    expect((new SaveDefaultProductType())->__invoke($application))
        ->refresh()
        ->loan->product_type->toBe(ProductType::ChattelMortgageSSA);
});
