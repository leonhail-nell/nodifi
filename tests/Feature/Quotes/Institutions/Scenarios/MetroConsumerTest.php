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

describe('Metro Consumer consumer scenarios', function () {
    it('returns correct data for scenario 1', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_1'))['lenders'])
            ->has('nod-asset-metro-consumer.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 6.64,
                'customer-rate' => 7.64,
                'term-in-months' => 36,
                'monthly-payment' => 2_843.49,
                'commission-inc-gst' => 1_437.43,
                'bank-fees' => 501.0,
                'broker-fee' => 500.0,
            ])->etc());
    });

    it('returns correct data for scenario 2', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_2'))['lenders'])
            ->has('nod-asset-metro-consumer.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 6.64,
                'customer-rate' => 6.64,
                'term-in-months' => 60,
                'monthly-payment' => 2_784.4,
                'commission-inc-gst' => 0.0,
                'bank-fees' => 501.0,
                'broker-fee' => 990.0,
            ])->etc());
    });

    it('returns correct data for scenario 3', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_3'))['lenders'])
            ->has('nod-asset-metro-consumer.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 7.54,
                'customer-rate' => 8.04,
                'term-in-months' => 60,
                'monthly-payment' => 668.33,
                'commission-inc-gst' => 529.74,
                'bank-fees' => 611.0,
                'broker-fee' => 1_500.0,
            ])->etc());
    });

    it('returns correct data for scenario 4', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_4'))['lenders'])
            ->has('nod-asset-metro-consumer.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 8.84,
                'customer-rate' => 10.34,
                'term-in-months' => 84,
                'monthly-payment' => 881.85,
                'commission-inc-gst' => 1_959.58,
                'bank-fees' => 501.0,
                'broker-fee' => 1_700.0,
            ])->etc());
    });

    it('returns correct data for scenario 5', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_5'))['lenders'])
            ->missing('nod-asset-metro-consumer');
    });

    it('returns correct data for scenario 6', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_6'))['lenders'])
            ->has('nod-asset-metro-consumer.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 6.64,
                'customer-rate' => 6.64,
                'term-in-months' => 60,
                'monthly-payment' => 897.64,
                'commission-inc-gst' => 0.0,
                'bank-fees' => 501.0,
                'broker-fee' => 1_500.0,
            ])->etc());
    });

    it('returns correct data for scenario 7', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_7'))['lenders'])
            ->has('nod-asset-metro-consumer.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 11.54,
                'customer-rate' => 11.54,
                'term-in-months' => 36,
                'monthly-payment' => 1_072.12,
                'commission-inc-gst' => 0.0,
                'bank-fees' => 611.0,
                'broker-fee' => 1_760.0,
            ])->etc());
    });

    it('returns correct data for scenario 8', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_8'))['lenders'])
            ->missing('nod-asset-metro-consumer');
    });

    it('returns correct data for scenario 9', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_9'))['lenders'])
            ->missing('nod-asset-metro-consumer');
    });

    it('returns correct data for scenario 10', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_10'))['lenders'])
            ->missing('nod-asset-metro-consumer');
    });
});
