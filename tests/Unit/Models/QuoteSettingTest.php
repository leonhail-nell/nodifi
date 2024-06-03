<?php

declare(strict_types=1);

use App\Enums\Quote\BrokerageMethod;
use App\Models\Application\QuoteSetting;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('calculates brokerage amount by method', function (
    string $brokerageAmount,
    BrokerageMethod $brokerageMethod,
    float $expectedBrokerageAmount,
) {
    $quoteSetting = QuoteSetting::factory()->forJetski()->make([
        'vehicle_purchase_price' => '54000',
        'brokerage_amount' => $brokerageAmount,
        'brokerage_method' => $brokerageMethod?->value,
    ]);

    expect($quoteSetting)->resolveBrokerageAmount()->toBe($expectedBrokerageAmount);
})->with([
    'Percentage' => [
        '5',
        BrokerageMethod::Percentage,
        2700.0,
    ],
    'Dollar' => [
        '1500',
        BrokerageMethod::Dollar,
        1500.0,
    ],
    'PreferredRate' => [
        '0',
        BrokerageMethod::PreferredRate,
        0,
    ],
]);
