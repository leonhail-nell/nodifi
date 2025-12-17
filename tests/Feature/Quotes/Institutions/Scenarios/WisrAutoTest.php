<?php

declare(strict_types=1);

use App\Quotes\Actions\RunQuote;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\Concerns\HasPayloads;
use Tests\QuoteTestCase;

uses(
    QuoteTestCase::class,
    HasPayloads::class
)->group('Quotes', 'Quotes-Wisr-Auto');

beforeEach(function () {
    test()->travelTo('2025-05-20');
});

describe('Wisr consumer scenarios', function () {
    it('returns correct data for scenario 1', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_1'))['lenders'])
            ->has('nod-asset-wisr-auto.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 6.04,
                'customer-rate' => 7.04,
                'term-in-months' => 36,
                'monthly-payment' => 2_830.44,
                'commission-inc-gst' => 2_250.0,
                'bank-fees' => 790.0,
                'broker-fee' => 500.0,
            ])->etc());
    });

    it('returns correct data for scenario 2', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_2'))['lenders'])
            ->has('nod-asset-wisr-auto.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 6.04,
                'customer-rate' => 6.04,
                'term-in-months' => 60,
                'monthly-payment' => 2_753.64,
                'commission-inc-gst' => 0.0,
                'bank-fees' => 790.0,
                'broker-fee' => 990.0,
            ])->etc());
    });

    it('returns correct data for scenario 3', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_3'))['lenders'])
            ->has('nod-asset-wisr-auto.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 8.54,
                'customer-rate' => 9.04,
                'term-in-months' => 60,
                'monthly-payment' => 887.45,
                'commission-inc-gst' => 500.0,
                'bank-fees' => 730.0,
                'broker-fee' => 1_500.0,
            ])->etc());
    });

    it('returns correct data for scenario 4', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_4'))['lenders'])
            ->missing('nod-asset-wisr-auto');
    });

    it('returns correct data for scenario 5', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_5'))['lenders'])
            ->missing('nod-asset-wisr-auto');
    });

    it('returns correct data for scenario 6', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_6'))['lenders'])
            ->has('nod-asset-wisr-auto.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 7.54,
                'customer-rate' => 7.54,
                'term-in-months' => 60,
                'monthly-payment' => 1_056.57,
                'commission-inc-gst' => 1_250.0,
                'bank-fees' => 680.0,
                'broker-fee' => 1_500.0,
            ])->etc());
    });

    it('returns correct data for scenario 7', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_7'))['lenders'])
            ->has('nod-asset-wisr-auto.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 11.09,
                'customer-rate' => 11.09,
                'term-in-months' => 36,
                'monthly-payment' => 1_082.93,
                'commission-inc-gst' => 750.0,
                'bank-fees' => 730.0,
                'broker-fee' => 2_000.0,
            ])->etc());
    });

    it('returns correct data for scenario 8', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_8'))['lenders'])
            ->missing('nod-asset-wisr-auto.actual-payment');
    });

    it('returns correct data for scenario 9', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_9'))['lenders'])
            ->missing('nod-asset-wisr-auto');
    });

    it('returns correct data for scenario 10', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_10'))['lenders'])
            ->has('nod-asset-wisr-auto.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 11.59,
                'customer-rate' => 13.09,
                'term-in-months' => 60,
                'monthly-payment' => 513.18,
                'commission-inc-gst' => 750.0,
                'bank-fees' => 570.0,
                'broker-fee' => 1_500.0,
            ])->etc());
    });
});
