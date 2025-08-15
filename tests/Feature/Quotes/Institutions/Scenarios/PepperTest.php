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
    test()->travelTo('2025-06-13');
});

describe('Pepper commercial scenarios', function () {
    it('returns correct data for scenario 1', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_1'))['lenders'])
            ->has('nod-asset-pepper.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 6.99,
                'customer-rate' => 8.3,
                'term-in-months' => 60,
                'monthly-payment' => 825.6,
                'commission-inc-gst' => 2_200.0,
                'bank-fees' => 505.0,
                'broker-fee' => 1_500.0,
            ])->etc());
    });

    it('returns correct data for scenario 2', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_2'))['lenders'])
            ->missing('nod-asset-pepper');
    });

    it('returns correct data for scenario 3', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_3'))['lenders'])
            ->missing('nod-asset-pepper');
    });

    it('returns correct data for scenario 4', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_4'))['lenders'])
            ->missing('nod-asset-pepper.actual-payment');
    });

    it('returns correct data for scenario 5', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_5'))['lenders'])
            ->has('nod-asset-pepper.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 6.99,
                'customer-rate' => 9.98,
                'term-in-months' => 48,
                'monthly-payment' => 3_319.24,
                'commission-inc-gst' => 7_986.3,
                'bank-fees' => 505.0,
                'broker-fee' => 1_500.0,
            ])->etc());
    });

    it('returns correct data for scenario 6', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_6'))['lenders'])
            ->missing('nod-asset-pepper.actual-payment');
    });

    it('returns correct data for scenario 7', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_7'))['lenders'])
            ->has('nod-asset-pepper.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 9.99,
                'customer-rate' => 18.39,
                'term-in-months' => 60,
                'monthly-payment' => 1_311.51,
                'commission-inc-gst' => 11_000.0,
                'bank-fees' => 505.0,
                'broker-fee' => 1_500.0,
            ])->etc());
    });

    it('returns correct data for scenario 8', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_8'))['lenders'])
            ->has('nod-asset-pepper.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 10.49,
                'customer-rate' => 10.55,
                'term-in-months' => 84,
                'monthly-payment' => 861.44,
                'commission-inc-gst' => 110.0,
                'bank-fees' => 505.0,
                'broker-fee' => 500.0,
            ])->etc());
    });

    it('returns correct data for scenario 9', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_9'))['lenders'])
            ->has('nod-asset-pepper.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 9.09,
                'customer-rate' => 11.89,
                'term-in-months' => 60,
                'monthly-payment' => 903.18,
                'commission-inc-gst' => 2_910.48,
                'bank-fees' => 606.0,
                'broker-fee' => 100.0,
            ])->etc());
    });

    it('returns correct data for scenario 10', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_10'))['lenders'])
            ->has('nod-asset-pepper.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 9.59,
                'customer-rate' => 9.59,
                'term-in-months' => 84,
                'monthly-payment' => 345.85,
                'commission-inc-gst' => 0.0,
                'bank-fees' => 606.0,
                'broker-fee' => 495.0,
            ])->etc());
    });
});
