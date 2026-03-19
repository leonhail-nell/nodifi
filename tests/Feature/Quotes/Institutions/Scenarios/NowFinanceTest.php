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

describe('Now Finance consumer scenarios', function () {
    it('returns correct data for scenario 1', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_1'))['lenders'])
            ->has('nod-asset-now-finance.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 7.89,
                'customer-rate' => 8.89,
                'term-in-months' => 36,
                'monthly-payment' => 2_888.96,
                'commission-inc-gst' => 2_001.89,
                'bank-fees' => 495.0,
                'broker-fee' => 500.0,
            ])->etc());
    });

    it('returns correct data for scenario 2', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_2'))['lenders'])
            ->has('nod-asset-now-finance.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 10.59,
                'customer-rate' => 10.59,
                'term-in-months' => 60,
                'monthly-payment' => 3_047.38,
                'commission-inc-gst' => 3_112.67,
                'bank-fees' => 495.0,
                'broker-fee' => 990.0,
            ])->etc());
    });

    it('returns correct data for scenario 3', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_3'))['lenders'])
            ->has('nod-asset-now-finance.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 13.59,
                'customer-rate' => 14.09,
                'term-in-months' => 60,
                'monthly-payment' => 979.11,
                'commission-inc-gst' => 461.94,
                'bank-fees' => 495.0,
                'broker-fee' => 1_500.0,
            ])->etc());
    });

    it('returns correct data for scenario 4', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_4'))['lenders'])
            ->has('nod-asset-now-finance.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 13.59,
                'customer-rate' => 15.09,
                'term-in-months' => 84,
                'monthly-payment' => 1_009.83,
                'commission-inc-gst' => 1_722.44,
                'bank-fees' => 495.0,
                'broker-fee' => 1_700.0,
            ])->etc());
    });

    it('returns correct data for scenario 5', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_5'))['lenders'])
            ->missing('nod-asset-now-finance');
    });

    it('returns correct data for scenario 6', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_6'))['lenders'])
            ->has('nod-asset-now-finance.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 8.89,
                'customer-rate' => 8.89,
                'term-in-months' => 60,
                'monthly-payment' => 943.59,
                'commission-inc-gst' => 1_143.89,
                'bank-fees' => 495.0,
                'broker-fee' => 1_500.0,
            ])->etc());
    });

    it('returns correct data for scenario 7', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_7'))['lenders'])
            ->has('nod-asset-now-finance.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 14.59,
                'customer-rate' => 14.59,
                'term-in-months' => 36,
                'monthly-payment' => 1_119.59,
                'commission-inc-gst' => 714.67,
                'bank-fees' => 495.0,
                'broker-fee' => 1_990.0,
            ])->etc());
    });

    it('returns correct data for scenario 8', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_8'))['lenders'])
            ->missing('nod-asset-now-finance.actual-payment');
    });

    it('returns correct data for scenario 9', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_9'))['lenders'])
            ->has('nod-asset-now-finance.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 13.59,
                'customer-rate' => 13.59,
                'term-in-months' => 84,
                'monthly-payment' => 953.21,
                'commission-inc-gst' => 0.0,
                'bank-fees' => 495.0,
                'broker-fee' => 990.0,
            ])->etc());
    });

    it('returns correct data for scenario 10', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_10'))['lenders'])
            ->has('nod-asset-now-finance.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 14.59,
                'customer-rate' => 14.59,
                'term-in-months' => 60,
                'monthly-payment' => 518.54,
                'commission-inc-gst' => 483.89,
                'bank-fees' => 495.0,
                'broker-fee' => 1_500.0,
            ])->etc());
    });
});
