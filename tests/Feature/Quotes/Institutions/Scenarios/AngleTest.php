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
    test()->travelTo('2026-02-19');
});

describe('Capital scenarios', function () {
    it('returns correct data for scenario 1', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_1'))['lenders'])
            ->has('nod-asset-angle.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 7.89,
                'customer-rate' => 8.71,
                'term-in-months' => 60,
                'monthly-payment' => 2_109.22,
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
                'base-rate' => 10.25,
                'customer-rate' => 13.54,
                'term-in-months' => 60,
                'monthly-payment' => 1_664.33,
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
                'base-rate' => 7.89,
                'customer-rate' => 9.48,
                'term-in-months' => 48,
                'monthly-payment' => 3_295.21,
                'commission-inc-gst' => 3_900.0,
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
            ->has('nod-asset-angle.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 7.99,
                'customer-rate' => 8.06,
                'term-in-months' => 72,
                'monthly-payment' => 903.26,
                'commission-inc-gst' => 100.0,
                'bank-fees' => 649.0,
                'broker-fee' => 500.0,
            ])->etc());
    });

    it('returns correct data for scenario 9', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_9'))['lenders'])
            ->has('nod-asset-angle.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 10.25,
                'customer-rate' => 11.93,
                'term-in-months' => 60,
                'monthly-payment' => 909.96,
                'commission-inc-gst' => 1_600.0,
                'bank-fees' => 649.0,
                'broker-fee' => 100.0,
            ])->etc());
    });

    it('returns correct data for scenario 10', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_10'))['lenders'])
            ->has('nod-asset-angle.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 12.95,
                'customer-rate' => 12.95,
                'term-in-months' => 60,
                'monthly-payment' => 485.5,
                'commission-inc-gst' => 0.0,
                'bank-fees' => 649.0,
                'broker-fee' => 495.0,
            ])->etc());
    });
});
