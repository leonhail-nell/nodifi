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

describe('Branded commmercial scenarios', function () {
    it('returns correct data for scenario 1', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_1'))['lenders'])
            ->has('nod-asset-branded-consumer.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 6.25,
                'customer-rate' => 7.25,
                'term-in-months' => 36,
                'monthly-payment' => 2_828.11,
                'commission-inc-gst' => 1_232.88,
                'bank-fees' => 496.0,
                'broker-fee' => 500.0,
            ])->etc());
    });

    it('returns correct data for scenario 2', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_2'))['lenders'])
            ->has('nod-asset-branded-consumer.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 7.25,
                'customer-rate' => 7.25,
                'term-in-months' => 60,
                'monthly-payment' => 2_826.31,
                'commission-inc-gst' => 0.0,
                'bank-fees' => 496.0,
                'broker-fee' => 990.0,
            ])->etc());
    });

    it('returns correct data for scenario 3', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_3'))['lenders'])
            ->has('nod-asset-branded-consumer.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 13.98,
                'customer-rate' => 14.48,
                'term-in-months' => 60,
                'monthly-payment' => 998.01,
                'commission-inc-gst' => 541.7,
                'bank-fees' => 596.0,
                'broker-fee' => 1_500.0,
            ])->etc());
    });

    it('returns correct data for scenario 4', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_4'))['lenders'])
            ->has('nod-asset-branded-consumer.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 8.45,
                'customer-rate' => 9.95,
                'term-in-months' => 60,
                'monthly-payment' => 1_114.67,
                'commission-inc-gst' => 1_884.32,
                'bank-fees' => 496.0,
                'broker-fee' => 1_650.0,
            ])->etc());
    });

    it('returns correct data for scenario 5', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_5'))['lenders'])
            ->missing('nod-asset-branded-consumer');
    });

    it('returns correct data for scenario 6', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_6'))['lenders'])
            ->has('nod-asset-branded-consumer.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 6.25,
                'customer-rate' => 6.25,
                'term-in-months' => 60,
                'monthly-payment' => 1019.28,
                'commission-inc-gst' => 0.0,
                'bank-fees' => 496.0,
                'broker-fee' => 1500.0,
            ])->etc());
    });

    it('returns correct data for scenario 7', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_7'))['lenders'])
            ->missing('nod-asset-branded-consumer');
    });

    it('returns correct data for scenario 8', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_8'))['lenders'])
            ->has('nod-asset-branded-consumer.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 13.98,
                'customer-rate' => 14.48,
                'term-in-months' => 60,
                'monthly-payment' => 1_939.9,
                'commission-inc-gst' => 1_057.08,
                'bank-fees' => 496.0,
                'broker-fee' => 1_650.0,
            ])->etc());
    });

    it('returns correct data for scenario 9', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_9'))['lenders'])
            ->has('nod-asset-branded-consumer.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 13.98,
                'customer-rate' => 13.98,
                'term-in-months' => 60,
                'monthly-payment' => 1_207.78,
                'commission-inc-gst' => 0.0,
                'bank-fees' => 596.0,
                'broker-fee' => 990.0,
            ])->etc());
    });

    it('returns correct data for scenario 10', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_10'))['lenders'])
            ->missing('nod-asset-branded-consumer');
    });
});
