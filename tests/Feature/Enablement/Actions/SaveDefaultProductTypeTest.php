<?php

declare(strict_types=1);

use App\Enablement\Actions\SaveDefaultProductType;
use App\Enums\Applications\ProductType;
use App\Models\Application\Application;
use App\Nodifi\Enum\Values\Frequency;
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

it('resets the frequency and term when the new application product type does not support it', function () {
    $application = Application::factory()
        ->commercialEntity()
        ->create();

    $application->loan->update([
        'product_type' => ProductType::PersonalLoan,
        'actual_payment_frequency' => Frequency::weekly()->value,
        'actual_term_months' => 12,
        'actual_term_payments' => 50,
    ]);

    expect((new SaveDefaultProductType())->__invoke($application))
        ->refresh()
        ->loan->product_type->toBe(ProductType::ChattelMortgageSSA)
        ->loan->actual_payment_frequency->toBe(Frequency::monthly()->value)
        ->loan->actual_term_months->toBeNull()
        ->loan->actual_term_partial_months->toBe(60.0)
        ->loan->actual_term_payments->toBe(60);
});

it('does not reset the frequency and term when the new application product type supports the existing', function () {
    $application = Application::factory()
        ->commercialEntity()
        ->create();

    $application->loan->update([
        'product_type' => ProductType::PersonalLoan,
        'actual_payment_frequency' => Frequency::quarterly()->value,
        'actual_term_months' => 12,
        'actual_term_payments' => 6,
    ]);

    expect((new SaveDefaultProductType())->__invoke($application))
        ->refresh()
        ->loan->product_type->toBe(ProductType::ChattelMortgageSSA)
        ->loan->actual_payment_frequency->toBe(Frequency::quarterly()->value)
        ->loan->actual_term_months->toBe(12)
        ->loan->actual_term_partial_months->toBe(18.0)
        ->loan->actual_term_payments->toBe(6);
});
