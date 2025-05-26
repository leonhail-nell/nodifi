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
    test()->travelTo('2025-05-21');
});

describe('Dynamoney commercial scenarios', function () {
    it('returns correct data for scenario 1', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_1'))['lenders'])
            ->has('nod-asset-dynamoney.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 7.39,
                'customer-rate' => 7.84,
                'term-in-months' => 60,
                'monthly-payment' => 4_041.90,
                'commission-inc-gst' => 2_200.0,
                'bank-fees' => 495.0,
                'broker-fee' => 990.0,
            ])->etc());
    });

    it('returns correct data for scenario 2', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_2'))['lenders'])
            ->has('nod-asset-dynamoney.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 8.64,
                'customer-rate' => 10.10,
                'term-in-months' => 60,
                'monthly-payment' => 3_188.06,
                'commission-inc-gst' => 5_500.0,
                'bank-fees' => 495.0,
                'broker-fee' => 500.0,
            ])->etc());
    });

    it('returns correct data for scenario 3', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_3'))['lenders'])
            ->has('nod-asset-dynamoney.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 12.59,
                'customer-rate' => 16.10,
                'term-in-months' => 60,
                'monthly-payment' => 1_726.32,
                'commission-inc-gst' => 6_160.0,
                'bank-fees' => 790.0,
                'broker-fee' => 990.0,
            ])->etc());
    });

    it('returns correct data for scenario 4', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_4'))['lenders'])
            ->missing('nod-asset-dynamoney.actual-payment');
    });

    it('returns correct data for scenario 5', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_5'))['lenders'])
            ->has('nod-asset-dynamoney.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 7.39,
                'customer-rate' => 9.77,
                'term-in-months' => 48,
                'monthly-payment' => 3_293.28,
                'commission-inc-gst' => 6_435.0,
                'bank-fees' => 495.0,
                'broker-fee' => 990.0,
            ])->etc());
    });

    it('returns correct data for scenario 6', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_6'))['lenders'])
            ->has('nod-asset-dynamoney.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 11.64,
                'customer-rate' => 11.97,
                'term-in-months' => 60,
                'monthly-payment' => 3_318.68,
                'commission-inc-gst' => 1_190.78,
                'bank-fees' => 495.0,
                'broker-fee' => 300.0,
            ])->etc());
    });

    it('returns correct data for scenario 7', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_7'))['lenders'])
            ->has('nod-asset-dynamoney.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 9.39,
                'customer-rate' => 10.85,
                'term-in-months' => 60,
                'monthly-payment' => 6_409.26,
                'commission-inc-gst' => 11_000.0,
                'bank-fees' => 495.0,
                'broker-fee' => 990.0,
            ])->etc());
    });

    it('returns correct data for scenario 8', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_8'))['lenders'])
            ->has('nod-asset-dynamoney.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 11.49,
                'customer-rate' => 11.65,
                'term-in-months' => 48,
                'monthly-payment' => 1_320.13,
                'commission-inc-gst' => 110.0,
                'bank-fees' => 495.0,
                'broker-fee' => 500.0,
            ])->etc());
    });

    it('returns correct data for scenario 9', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_9'))['lenders'])
            ->has('nod-asset-dynamoney.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 11.19,
                'customer-rate' => 11.85,
                'term-in-months' => 60,
                'monthly-payment' => 897.66,
                'commission-inc-gst' => 660.0,
                'bank-fees' => 790.0,
                'broker-fee' => 100.0,
            ])->etc());
    });

    it('returns correct data for scenario 10', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_10'))['lenders'])
            ->has('nod-asset-dynamoney.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 10.69,
                'customer-rate' => 10.69,
                'term-in-months' => 60,
                'monthly-payment' => 449.13,
                'commission-inc-gst' => 0.0,
                'bank-fees' => 495.0,
                'broker-fee' => 495.0,
            ])->etc());
    });
});
