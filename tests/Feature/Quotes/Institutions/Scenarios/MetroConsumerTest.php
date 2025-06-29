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

describe('Metro Consumer consumer scenarios', function () {
    it('returns correct data for scenario 1', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_1'))['lenders'])
            ->missing('nod-asset-metro-consumer');
    });

    it('returns correct data for scenario 2', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_2'))['lenders'])
            ->missing('nod-asset-metro-consumer');
    });

    it('returns correct data for scenario 3', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_3'))['lenders'])
            ->missing('nod-asset-metro-consumer');
    });

    it('returns correct data for scenario 4', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_4'))['lenders'])
            ->missing('nod-asset-metro-consumer');
    });

    it('returns correct data for scenario 5', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_5'))['lenders'])
            ->missing('nod-asset-metro-consumer');
    });

    it('returns correct data for scenario 6', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_6'))['lenders'])
            ->has('nod-asset-metro-consumer.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 6.89,
                'customer-rate' => 6.89,
                'term-in-months' => 60,
                'monthly-payment' => 895.28,
                'commission-inc-gst' => 0.0,
                'bank-fees' => 501.0,
                'broker-fee' => 1_500.0,
            ])->etc());
    });

    it('returns correct data for scenario 7', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_7'))['lenders'])
            ->has('nod-asset-metro-consumer.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 11.79,
                'customer-rate' => 11.79,
                'term-in-months' => 36,
                'monthly-payment' => 1_073.31,
                'commission-inc-gst' => 0.0,
                'bank-fees' => 611.0,
                'broker-fee' => 1_760.0,
            ])->etc());
    });

    it('returns correct data for scenario 8', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_8'))['lenders'])
            ->missing('nod-asset-metro-consumer');
    });

    it('returns correct data for scenario 9', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_9'))['lenders'])
            ->missing('nod-asset-metro-consumer');
    });

    it('returns correct data for scenario 10', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_10'))['lenders'])
            ->missing('nod-asset-metro-consumer');
    });
});
