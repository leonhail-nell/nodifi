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
    test()->travelTo('2025-05-22');
});

describe('Finance One commercial scenarios', function () {
    it('returns correct data for scenario 1', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_1'))['lenders'])
            ->has('nod-asset-finance-one-commercial.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 12.45,
                'customer-rate' => 14.29,
                'term-in-months' => 60,
                'monthly-payment' => 1_235.07,
                'commission-inc-gst' => 2_200.0,
                'bank-fees' => 795.0,
                'broker-fee' => 1430.0,
            ])->etc());
    });

    it('returns correct data for scenario 2', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_2'))['lenders'])
            ->missing('nod-asset-finance-one-commercial.actual-payment');
    });

    it('returns correct data for scenario 3', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_3'))['lenders'])
            ->has('nod-asset-finance-one-commercial.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 14.45,
                'customer-rate' => 18.21,
                'term-in-months' => 60,
                'monthly-payment' => 1_854.22,
                'commission-inc-gst' => 6_160.0,
                'bank-fees' => 795.0,
                'broker-fee' => 1_430.0,
            ])->etc());
    });

    it('returns correct data for scenario 4', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_4'))['lenders'])
            ->missing('nod-asset-finance-one-commercial.actual-payment');
    });

    it('returns correct data for scenario 5', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_5'))['lenders'])
            ->missing('nod-asset-finance-one-commercial.actual-payment');
    });

    it('returns correct data for scenario 6', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_6'))['lenders'])
            ->has('nod-asset-finance-one-commercial.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 19.45,
                'customer-rate' => 20.8,
                'term-in-months' => 60,
                'monthly-payment' => 1_142.27,
                'commission-inc-gst' => 1_190.78,
                'bank-fees' => 1_095.0,
                'broker-fee' => 300.0,
            ])->etc());
    });

    it('returns correct data for scenario 7', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_7'))['lenders'])
            ->has('nod-asset-finance-one-commercial.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 15.95,
                'customer-rate' => 19.72,
                'term-in-months' => 60,
                'monthly-payment' => 1_401.78,
                'commission-inc-gst' => 4_400.0,
                'bank-fees' => 1_095.0,
                'broker-fee' => 1_100.0,
            ])->etc());
    });

    it('returns correct data for scenario 8', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_8'))['lenders'])
            ->missing('nod-asset-finance-one-commercial.actual-payment');
    });

    it('returns correct data for scenario 9', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_9'))['lenders'])
            ->has('nod-asset-finance-one-commercial.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 12.45,
                'customer-rate' => 12.45,
                'term-in-months' => 60,
                'monthly-payment' => 935.51,
                'commission-inc-gst' => 0.0,
                'bank-fees' => 995.0,
                'broker-fee' => 100.0,
            ])->etc());
    });

    it('returns correct data for scenario 10', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_10'))['lenders'])
            ->has('nod-asset-finance-one-commercial.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 12.45,
                'customer-rate' => 12.45,
                'term-in-months' => 84,
                'monthly-payment' => 396.55,
                'commission-inc-gst' => 0.0,
                'bank-fees' => 995.0,
                'broker-fee' => 495.0,
            ])->etc());
    });
});
