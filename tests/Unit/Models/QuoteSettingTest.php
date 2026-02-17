<?php

declare(strict_types=1);

use App\Enums\ProductType;
use App\Enums\Quote\BrokerageMethod;
use App\Enums\QuoteType;
use App\Models\Application\QuoteSetting;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('calculates brokerage amount by method', function (
    float $amountRequired,
    string $brokerageAmount,
    BrokerageMethod $brokerageMethod,
    float $expectedBrokerageAmount,
) {
    $quoteSetting = QuoteSetting::factory()->forJetski()->make([
        'vehicle_purchase_price' => '54000',
        'amount_required' => $amountRequired,
        'brokerage_amount' => $brokerageAmount,
        'brokerage_method' => $brokerageMethod?->value,
    ]);

    expect($quoteSetting)->resolveBrokerageAmount()->toBe($expectedBrokerageAmount);
})->with([
    'Percentage' => [
        4000.0,
        '5',
        BrokerageMethod::Percentage,
        200.0,
    ],
    'Dollar' => [
        4000.0,
        '1500',
        BrokerageMethod::Dollar,
        1500.0,
    ],
    'PreferredRate' => [
        4000.0,
        '0',
        BrokerageMethod::PreferredRate,
        0,
    ],
    'Reported percentage Liberty bug' => [
        59985,
        '3',
        BrokerageMethod::Percentage,
        1799.55,
    ],
]);

it('identifies application quotes', function () {
    QuoteSetting::factory()->times(2)->sequence(
        ['name' => 'Application Quote', 'quote_type' => QuoteType::Application],
        ['name' => 'Standalone Quote', 'quote_type' => QuoteType::Standalone],
    )->create();

    expect(QuoteSetting::application()->get())
        ->toHaveCount(1)
        ->first()->name->toBe('Application Quote')
        ->first()->quote_type->toBe(QuoteType::Application);
});

it('identifies standalone quotes', function () {
    QuoteSetting::factory()->times(2)->sequence(
        ['name' => 'Application Quote', 'quote_type' => QuoteType::Application],
        ['name' => 'Standalone Quote', 'quote_type' => QuoteType::Standalone],
    )->create();

    expect(QuoteSetting::standalone()->get())
        ->toHaveCount(1)
        ->first()->name->toBe('Standalone Quote')
        ->first()->quote_type->toBe(QuoteType::Standalone);
});

it('identifies secured quotes', function () {
    QuoteSetting::factory()->times(2)->sequence(
        ['name' => 'Secured Quote', 'product_type' => ProductType::Secured],
        ['name' => 'Unsecured Quote', 'product_type' => ProductType::Unsecured],
    )->create();

    expect(QuoteSetting::secured()->get())
        ->toHaveCount(1)
        ->first()->name->toBe('Secured Quote')
        ->first()->product_type->toBe(ProductType::Secured);
});

it('identifies unsecured quotes', function () {
    QuoteSetting::factory()->times(2)->sequence(
        ['name' => 'Secured Quote', 'product_type' => ProductType::Secured],
        ['name' => 'Unsecured Quote', 'product_type' => ProductType::Unsecured],
    )->create();

    expect(QuoteSetting::unsecured()->get())
        ->toHaveCount(1)
        ->first()->name->toBe('Unsecured Quote')
        ->first()->product_type->toBe(ProductType::Unsecured);
});

it('handles quote details', function () {
    $quote = QuoteSetting::make([
        'name' => 'Foo',
        'product_type' => ProductType::Secured,
        'balloon_requested' => 10_000.00,
        'amount_required' => 55_000.00,
        'term_requested' => '60',
    ]);

    expect($quote)
        ->quoteName()->toBe('Foo')
        ->productType()->toBe('Secured')
        ->balloonAmount()->toBe(10_000.00)
        ->loanAmount()->toBe(55_000.00)
        ->loanTerm()->toBe(60);
});

it('handles empty quote details', function () {
    $quote = QuoteSetting::make([
        'name' => null,
        'product_type' => null,
        'balloon_requested' => null,
        'amount_required' => null,
        'term_requested' => null,
    ]);

    expect($quote)
        ->quoteName()->toBe('')
        ->productType()->toBe('')
        ->balloonAmount()->toBeNull()
        ->loanAmount()->toBeNull()
        ->loanTerm()->toBeNull();
});

it('identifies whether the quote setting on a lender comparison is scoped to an application', function (QuoteSetting $quoteSetting, bool $expected) {
    expect($quoteSetting->isApplicationQuote())->toBe($expected);
})->with([
    'Application Quote' => [QuoteSetting::factory()->application()->make(), true],
    'Standalone Quote' => [QuoteSetting::factory()->standalone()->make(), false],
    'Secured Quote' => [QuoteSetting::factory()->secured()->make(), false],
    'Unsecured Quote' => [QuoteSetting::factory()->unsecured()->make(), false],
]);
