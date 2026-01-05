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

describe('Capital scenarios', function () {
    it('returns correct data for scenario 1', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_1'))['lenders'])
            ->has('nod-asset-angle.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 7.49,
                'customer-rate' => 8.31,
                'term-in-months' => 60,
                'monthly-payment' => 2_089.38,
                'commission-inc-gst' => 2_000.0,
                'bank-fees' => 649.0,
                'broker-fee' => 1_400.0,
            ])->etc());
    });

    it('returns correct data for scenario 2', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_2'))['lenders'])
            ->missing('nod-asset-angle');
    });

    it('returns correct data for scenario 3', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_3'))['lenders'])
            ->has('nod-asset-angle.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 9.75,
                'customer-rate' => 13.03,
                'term-in-months' => 60,
                'monthly-payment' => 1_645.23,
                'commission-inc-gst' => 5_600.0,
                'bank-fees' => 649.0,
                'broker-fee' => 1_400.0,
            ])->etc());
    });

    it('returns correct data for scenario 4', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_4'))['lenders'])
            ->missing('nod-asset-angle');
    });

    it('returns correct data for scenario 5', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_5'))['lenders'])
            ->has('nod-asset-angle.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 7.49,
                'customer-rate' => 9.60,
                'term-in-months' => 48,
                'monthly-payment' => 3_302.26,
                'commission-inc-gst' => 5_200.0,
                'bank-fees' => 649.0,
                'broker-fee' => 1_400.0,
            ])->etc());
    });

    it('returns correct data for scenario 6', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_6'))['lenders'])
            ->missing('nod-asset-angle');
    });

    it('returns correct data for scenario 7', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_7'))['lenders'])
            ->missing('nod-asset-angle');
    });

    it('returns correct data for scenario 8', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_8'))['lenders'])
            ->missing('nod-asset-angle');
    });

    it('returns correct data for scenario 9', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_9'))['lenders'])
            ->has('nod-asset-angle.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 9.75,
                'customer-rate' => 11.83,
                'term-in-months' => 60,
                'monthly-payment' => 907.99,
                'commission-inc-gst' => 2_000.0,
                'bank-fees' => 649.0,
                'broker-fee' => 100.0,
            ])->etc());
    });

    it('returns correct data for scenario 10', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_10'))['lenders'])
            ->has('nod-asset-angle.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 10.45,
                'customer-rate' => 10.45,
                'term-in-months' => 60,
                'monthly-payment' => 382.33,
                'commission-inc-gst' => 0.0,
                'bank-fees' => 649.0,
                'broker-fee' => 495.0,
            ])->etc());
    });
});
