<?php

declare(strict_types=1);

use App\Quotes\Actions\RunQuote;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\Concerns\HasPayloads;
use Tests\QuoteTestCase;

uses(
    QuoteTestCase::class,
    HasPayloads::class,
)->group('Quotes', 'Quotes-Scenarios', 'Quotes-Scenarios-Consumer');

beforeEach(function () {
    test()->travelTo('2025-05-05');
});

describe('FirstMac consumer scenarios', function () {
    it('returns correct data for scenario 1', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_1'))['lenders'])
            ->has('nod-asset-first-mac.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 7.09,
                'customer-rate' => 8.09,
                'term-in-months' => 36,
                'monthly-payment' => 2_863.36,
                'commission-inc-gst' => 1_432.24,
                'bank-fees' => 499.0,
                'broker-fee' => 500.0,
            ])->etc());
    });

    it('returns correct data for scenario 2', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_2'))['lenders'])
            ->has('nod-asset-first-mac.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 7.09,
                'customer-rate' => 8.09,
                'term-in-months' => 60,
                'monthly-payment' => 2_882.98,
                'commission-inc-gst' => 3_510.12,
                'bank-fees' => 499.0,
                'broker-fee' => 990.0,
            ])->etc());
    });

    it('returns correct data for scenario 3', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_3'))['lenders'])
            ->has('nod-asset-first-mac.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 7.29,
                'customer-rate' => 7.79,
                'term-in-months' => 60,
                'monthly-payment' => 851.54,
                'commission-inc-gst' => 520.07,
                'bank-fees' => 599.0,
                'broker-fee' => 1_210.0,
            ])->etc());
    });

    it('returns correct data for scenario 4', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_4'))['lenders'])
            ->has('nod-asset-first-mac.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 8.09,
                'customer-rate' => 9.59,
                'term-in-months' => 84,
                'monthly-payment' => 862.73,
                'commission-inc-gst' => 2_634.66,
                'bank-fees' => 499.0,
                'broker-fee' => 1_650.0,
            ])->etc());
    });

    it('returns correct data for scenario 5', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_5'))['lenders'])
            ->missing('nod-asset-first-mac');
    });

    it('returns correct data for scenario 6', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_6'))['lenders'])
            ->has('nod-asset-first-mac.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 7.09,
                'customer-rate' => 8.09,
                'term-in-months' => 60,
                'monthly-payment' => 928.82,
                'commission-inc-gst' => 1_473.36,
                'bank-fees' => 499.0,
                'broker-fee' => 1_500.0,
            ])->etc());
    });

    it('returns correct data for scenario 7', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_7'))['lenders'])
            ->has('nod-asset-first-mac.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 8.49,
                'customer-rate' => 9.49,
                'term-in-months' => 36,
                'monthly-payment' => 1_023.58,
                'commission-inc-gst' => 505.26,
                'bank-fees' => 499.0,
                'broker-fee' => 1_210.0,
            ])->etc());
    });

    it('returns correct data for scenario 8', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_8'))['lenders'])
            ->missing('nod-asset-first-mac.actual-payment');
    });

    it('returns correct data for scenario 9', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_9'))['lenders'])
            ->has('nod-asset-first-mac.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 9.29,
                'customer-rate' => 9.29,
                'term-in-months' => 84,
                'monthly-payment' => 845.63,
                'commission-inc-gst' => 0.0,
                'bank-fees' => 599.0,
                'broker-fee' => 990.0,
            ])->etc());
    });

    it('returns correct data for scenario 10', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_10'))['lenders'])
            ->missing('nod-asset-first-mac.actual-payment');
    });
});
