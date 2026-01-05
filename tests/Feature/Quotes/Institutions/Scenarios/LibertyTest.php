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
                'base-rate' => 6.79,
                'customer-rate' => 7.79,
                'term-in-months' => 36,
                'monthly-payment' => 2856.09,
                'commission-inc-gst' => 1_377.97,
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
            ->missing('nod-asset-liberty');
    });

    it('returns correct data for scenario 4', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_4'))['lenders'])
            ->missing('nod-asset-liberty');
    });

    it('returns correct data for scenario 5', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_5'))['lenders'])
            ->missing('nod-asset-liberty');
    });

    it('returns correct data for scenario 6', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_6'))['lenders'])
            ->has('nod-asset-liberty.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 3.99,
                'customer-rate' => 3.99,
                'term-in-months' => 60,
                'monthly-payment' => 818.49,
                'commission-inc-gst' => 0.0,
                'bank-fees' => 605.2,
                'broker-fee' => 1_500.0,
            ])->etc());
    });

    it('returns correct data for scenario 7', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_7'))['lenders'])
            ->has('nod-asset-liberty.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 22.74,
                'customer-rate' => 22.74,
                'term-in-months' => 36,
                'monthly-payment' => 1_381.52,
                'commission-inc-gst' => 0.0,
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
                'base-rate' => 24.99,
                'customer-rate' => 26.49,
                'term-in-months' => 60,
                'monthly-payment' => 738.73,
                'commission-inc-gst' => 795.47,
                'bank-fees' => 2_605.2,
                'broker-fee' => 1_500.0,
            ])->etc());
    });
});
