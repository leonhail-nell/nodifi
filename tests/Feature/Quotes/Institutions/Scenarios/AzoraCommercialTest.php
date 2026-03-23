<?php

declare(strict_types=1);

use App\Quotes\Actions\RunQuote;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\Concerns\HasPayloads;
use Tests\QuoteTestCase;

uses(
    QuoteTestCase::class,
    HasPayloads::class,
)->group('Quotes', 'Quotes-Scenarios', 'Quotes-Scenarios-Commercial');

beforeEach(function () {
    test()->travelTo('2025-05-20');
});

describe('Azora commmercial scenarios', function () {
    it('returns correct data for scenario 1', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_1'))['lenders'])
            ->has('nod-asset-azora-commercial.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 8.80,
                'customer-rate' => 9.67,
                'term-in-months' => 60,
                'monthly-payment' => 2_138.71,
                'commission-inc-gst' => 2_000.0,
                'bank-fees' => 550.0,
                'broker-fee' => 990.0,
            ])->etc());
    });

    it('returns correct data for scenario 2', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_2'))['lenders'])
            ->missing('nod-asset-azora-commercial.actual-payment');
    });

    it('returns correct data for scenario 3', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_3'))['lenders'])
            ->has('nod-asset-azora-commercial.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 12.8,
                'customer-rate' => 17.18,
                'term-in-months' => 60,
                'monthly-payment' => 1_779.7,
                'commission-inc-gst' => 7_000.0,
                'bank-fees' => 750.0,
                'broker-fee' => 990.0,
            ])->etc());
    });

    it('returns correct data for scenario 4', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_4'))['lenders'])
            ->has('nod-asset-azora-commercial.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 14.3,
                'customer-rate' => 17.65,
                'term-in-months' => 60,
                'monthly-payment' => 1_034.68,
                'commission-inc-gst' => 3_000.0,
                'bank-fees' => 550.0,
                'broker-fee' => 500.0,
            ])->etc());
    });

    it('returns correct data for scenario 5', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_5'))['lenders'])
            ->has('nod-asset-azora-commercial.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 8.99,
                'customer-rate' => 9.79,
                'term-in-months' => 48,
                'monthly-payment' => 3_311.57,
                'commission-inc-gst' => 1_950.0,
                'bank-fees' => 550.0,
                'broker-fee' => 990.0,
            ])->etc());
    });

    it('returns correct data for scenario 6', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_6'))['lenders'])
            ->missing('nod-asset-azora-commercial.actual-payment');
    });

    it('returns correct data for scenario 7', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_7'))['lenders'])
            ->missing('nod-asset-azora-commercial.actual-payment');
    });

    it('returns correct data for scenario 8', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_8'))['lenders'])
            ->missing('nod-asset-azora-commercial.actual-payment');
    });

    it('returns correct data for scenario 9', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_9'))['lenders'])
            ->has('nod-asset-azora-commercial.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 10.99,
                'customer-rate' => 11.87,
                'term-in-months' => 60,
                'monthly-payment' => 912.15,
                'commission-inc-gst' => 800.0,
                'bank-fees' => 750.0,
                'broker-fee' => 100.0,
            ])->etc());
    });

    it('returns correct data for scenario 10', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_10'))['lenders'])
            ->missing('nod-asset-azora-commercial.actual-payment');
    });
});
