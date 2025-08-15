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

describe('Morris scenarios', function () {
    it('returns correct data for scenario 1', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_1'))['lenders'])
            ->has('nod-asset-morris.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 18.95,
                'customer-rate' => 20.57,
                'term-in-months' => 60,
                'monthly-payment' => 1_229.08,
                'commission-inc-gst' => 2_200.0,
                'bank-fees' => 950.0,
                'broker-fee' => 0.0,
            ])->etc());
    });

    it('returns correct data for scenario 2', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_2'))['lenders'])
            ->missing('nod-asset-morris');
    });

    it('returns correct data for scenario 3', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_3'))['lenders'])
            ->has('nod-asset-morris.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 16.95,
                'customer-rate' => 20.57,
                'term-in-months' => 60,
                'monthly-payment' => 1_912.81,
                'commission-inc-gst' => 6_160.0,
                'bank-fees' => 1045.0,
                'broker-fee' => 0.0,
            ])->etc());
    });

    it('returns correct data for scenario 4', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_4'))['lenders'])
            ->has('nod-asset-morris.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 18.95,
                'customer-rate' => 18.95,
                'term-in-months' => 60,
                'monthly-payment' => 1_328.22,
                'commission-inc-gst' => 0.0,
                'bank-fees' => 950.0,
                'broker-fee' => 0.0,
            ])->etc());
    });

    it('returns correct data for scenario 5', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_5'))['lenders'])
            ->missing('nod-asset-morris');
    });

    it('returns correct data for scenario 6', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_6'))['lenders'])
            ->has('nod-asset-morris.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 18.95,
                'customer-rate' => 20.27,
                'term-in-months' => 60,
                'monthly-payment' => 1_080.86,
                'commission-inc-gst' => 1_190.78,
                'bank-fees' => 950.0,
                'broker-fee' => 0.0,
            ])->etc());
    });

    it('returns correct data for scenario 7', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_7'))['lenders'])
            ->has('nod-asset-morris.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 18.95,
                'customer-rate' => 22.61,
                'term-in-months' => 60,
                'monthly-payment' => 1_361.76,
                'commission-inc-gst' => 4_400.0,
                'bank-fees' => 950.0,
                'broker-fee' => 0.0,
            ])->etc());
    });

    it('returns correct data for scenario 8', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_8'))['lenders'])
            ->has('nod-asset-morris.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 18.95,
                'customer-rate' => 19.03,
                'term-in-months' => 60,
                'monthly-payment' => 1_179.03,
                'commission-inc-gst' => 110.0,
                'bank-fees' => 950.0,
                'broker-fee' => 0.0,
            ])->etc());
    });

    it('returns correct data for scenario 9', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_9'))['lenders'])
            ->has('nod-asset-morris.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 18.95,
                'customer-rate' => 18.95,
                'term-in-months' => 60,
                'monthly-payment' => 1_074.14,
                'commission-inc-gst' => 0.0,
                'bank-fees' => 1_145.0,
                'broker-fee' => 0.0,
            ])->etc());
    });

    it('returns correct data for scenario 10', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_10'))['lenders'])
            ->has('nod-asset-morris.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 18.95,
                'customer-rate' => 18.95,
                'term-in-months' => 60,
                'monthly-payment' => 495.15,
                'commission-inc-gst' => 0.0,
                'bank-fees' => 1145.0,
                'broker-fee' => 0.0,
            ])->etc());
    });
});
