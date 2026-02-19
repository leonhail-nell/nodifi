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
    test()->travelTo('2025-05-05');
});

describe('Metro commercial scenarios', function () {
    it('returns correct data for scenario 1', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_1'))['lenders'])
            ->has('nod-asset-metro.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 8.15,
                'customer-rate' => 9.01,
                'term-in-months' => 60,
                'monthly-payment' => 2_095.08,
                'commission-inc-gst' => 2_200.0,
                'bank-fees' => 450.0,
                'broker-fee' => 495.0,
            ])->etc());
    });

    it('returns correct data for scenario 2', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_2'))['lenders'])
            ->has('nod-asset-metro.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 8.15,
                'customer-rate' => 9.58,
                'term-in-months' => 60,
                'monthly-payment' => 3_175.07,
                'commission-inc-gst' => 5_500.0,
                'bank-fees' => 450.0,
                'broker-fee' => 495.0,
            ])->etc());
    });

    it('returns correct data for scenario 3', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_3'))['lenders'])
            ->missing('nod-asset-metro');
    });

    it('returns correct data for scenario 4', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_4'))['lenders'])
            ->missing('nod-asset-metro');
    });

    it('returns correct data for scenario 5', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_5'))['lenders'])
            ->has('nod-asset-metro.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 8.4,
                'customer-rate' => 9.79,
                'term-in-months' => 48,
                'monthly-payment' => 3_280.13,
                'commission-inc-gst' => 3_600.06,
                'bank-fees' => 450.0,
                'broker-fee' => 495.0,
            ])->etc());
    });

    it('returns correct data for scenario 6', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_6'))['lenders'])
            ->missing('nod-asset-metro');
    });

    it('returns correct data for scenario 7', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_7'))['lenders'])
            ->missing('nod-asset-metro');
    });

    it('returns correct data for scenario 8', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_8'))['lenders'])
            ->has('nod-asset-metro.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 8.45,
                'customer-rate' => 8.54,
                'term-in-months' => 60,
                'monthly-payment' => 1_045.4,
                'commission-inc-gst' => 110.0,
                'bank-fees' => 450.0,
                'broker-fee' => 495.0,
            ])->etc());
    });

    it('returns correct data for scenario 9', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_9'))['lenders'])
            ->has('nod-asset-metro.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 12.2,
                'customer-rate' => 12.2,
                'term-in-months' => 24,
                'monthly-payment' => 1_908.76,
                'commission-inc-gst' => 0.0,
                'bank-fees' => 375.0,
                'broker-fee' => 100.0,
            ])->etc());
    });

    it('returns correct data for scenario 10', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_10'))['lenders'])
            ->missing('nod-asset-metro');
    });
});
