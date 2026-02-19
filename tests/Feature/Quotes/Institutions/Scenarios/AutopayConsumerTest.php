<?php

declare(strict_types=1);

use App\Quotes\Actions\RunQuote;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\Concerns\HasPayloads;
use Tests\QuoteTestCase;

uses(
    QuoteTestCase::class,
    HasPayloads::class,
)->group('Quotes', 'Quotes-Scenarios', 'Quotes-Scenarios-Consumer', 'Autopay-Consumer');

beforeEach(function () {
    test()->travelTo('2026-02-12');
});

describe('Autopay Consumer consumer scenarios', function () {
    it('returns correct data for scenario 1', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_1'))['lenders'])
            ->missing('nod-asset-autopay-consumer');
    });

    it('returns correct data for scenario 2', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_2'))['lenders'])
            ->missing('nod-asset-autopay-consumer');
    });

    it('returns correct data for scenario 3', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_3'))['lenders'])
            ->missing('nod-asset-autopay-consumer');
    });

    it('returns correct data for scenario 4', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_4'))['lenders'])
            ->missing('nod-asset-autopay-consumer');
    });

    it('returns correct data for scenario 5', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_5'))['lenders'])
            ->missing('nod-asset-autopay-consumer');
    });

    it('returns correct data for scenario 6', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_6'))['lenders'])
            ->has('nod-asset-autopay-consumer.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 7.95,
                'customer-rate' => 7.95,
                'term-in-months' => 60,
                'monthly-payment' => 930.16,
                'commission-inc-gst' => 1_040.80,
                'bank-fees' => 550.0,
                'broker-fee' => 1_490.0,
            ])->etc());
    });

    it('returns correct data for scenario 7', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_7'))['lenders'])
            ->has('nod-asset-autopay-consumer.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 9.30,
                'customer-rate' => 9.30,
                'term-in-months' => 36,
                'monthly-payment' => 1_035.84,
                'commission-inc-gst' => 640.80,
                'bank-fees' => 550.0,
                'broker-fee' => 1_490.0,
            ])->etc());
    });

    it('returns correct data for scenario 8', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_8'))['lenders'])
            ->missing('nod-asset-autopay-consumer');
    });

    it('returns correct data for scenario 9', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_9'))['lenders'])
            ->has('nod-asset-autopay-consumer.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 10.33,
                'customer-rate' => 10.33,
                'term-in-months' => 84,
                'monthly-payment' => 876.94,
                'commission-inc-gst' => 0.0,
                'bank-fees' => 550.0,
                'broker-fee' => 990.0,
            ])->etc());
    });

    it('returns correct data for scenario 10', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_10'))['lenders'])
            ->has('nod-asset-autopay-consumer.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 13.58,
                'customer-rate' => 15.18,
                'term-in-months' => 48,
                'monthly-payment' => 627.9,
                'commission-inc-gst' => 881.60,
                'bank-fees' => 550.0,
                'broker-fee' => 1_490.0,
            ])->etc());
    });
});
