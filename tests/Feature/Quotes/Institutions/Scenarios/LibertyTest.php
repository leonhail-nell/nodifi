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

describe('Liberty consumer scenarios', function () {
    it('returns correct data for scenario 1', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_1'))['lenders'])
            ->has('nod-asset-liberty.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 6.59,
                'customer-rate' => 7.59,
                'term-in-months' => 36,
                'monthly-payment' => 2_847.71,
                'commission-inc-gst' => 1_753.78,
                'bank-fees' => 605.2,
                'broker-fee' => 500.0,
            ])->etc());
    });

    it('returns correct data for scenario 2', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_2'))['lenders'])
            ->missing('nod-asset-liberty');
    });

    it('returns correct data for scenario 3', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_3'))['lenders'])
            ->has('nod-asset-liberty.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 10.29,
                'customer-rate' => 10.79,
                'term-in-months' => 60,
                'monthly-payment' => 921.07,
                'commission-inc-gst' => 204.08,
                'bank-fees' => 605.2,
                'broker-fee' => 1_500.0,
            ])->etc());
    });

    it('returns correct data for scenario 4', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_4'))['lenders'])
            ->has('nod-asset-liberty.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 8.49,
                'customer-rate' => 9.99,
                'term-in-months' => 84,
                'monthly-payment' => 878.06,
                'commission-inc-gst' => 760.55,
                'bank-fees' => 605.2,
                'broker-fee' => 1_700.0,
            ])->etc());
    });

    it('returns correct data for scenario 5', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_5'))['lenders'])
            ->missing('nod-asset-liberty');
    });

    it('returns correct data for scenario 6', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_6'))['lenders'])
            ->has('nod-asset-liberty.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 6.89,
                'customer-rate' => 6.89,
                'term-in-months' => 60,
                'monthly-payment' => 898.97,
                'commission-inc-gst' => 286.58,
                'bank-fees' => 605.2,
                'broker-fee' => 1_500.0,
            ])->etc());
    });

    it('returns correct data for scenario 7', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_7'))['lenders'])
            ->has('nod-asset-liberty.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 18.74,
                'customer-rate' => 18.74,
                'term-in-months' => 36,
                'monthly-payment' => 1_308.64,
                'commission-inc-gst' => 1_173.32,
                'bank-fees' => 3_605.2,
                'broker-fee' => 1_950.0,
            ])->etc());
    });

    it('returns correct data for scenario 8', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_8'))['lenders'])
            ->missing('nod-asset-liberty');
    });

    it('returns correct data for scenario 9', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_9'))['lenders'])
            ->missing('nod-asset-liberty');
    });

    it('returns correct data for scenario 10', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_10'))['lenders'])
            ->has('nod-asset-liberty.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 19.99,
                'customer-rate' => 19.99,
                'term-in-months' => 60,
                'monthly-payment' => 648.51,
                'commission-inc-gst' => 795.47,
                'bank-fees' => 2_605.2,
                'broker-fee' => 1_500.0,
            ])->etc());
    });
});
