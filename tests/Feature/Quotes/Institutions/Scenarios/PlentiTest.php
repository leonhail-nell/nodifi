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

describe('Plenti Auto commercial scenarios', function () {
    it('returns correct data for scenario 1', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_1'))['lenders'])
            ->has('nod-asset-plenti.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 7.24,
                'customer-rate' => 8.13,
                'term-in-months' => 60,
                'monthly-payment' => 2_104.9,
                'commission-inc-gst' => 2_200.0,
                'bank-fees' => 499.0,
                'broker-fee' => 2_500.0,
            ])->etc());
    });

    it('returns correct data for scenario 2', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_2'))['lenders'])
            ->missing('nod-asset-plenti');
    });

    it('returns correct data for scenario 3', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_3'))['lenders'])
            ->has('nod-asset-plenti.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 11.74,
                'customer-rate' => 15.01,
                'term-in-months' => 60,
                'monthly-payment' => 1_761.25,
                'commission-inc-gst' => 5_600.0,
                'bank-fees' => 599.0,
                'broker-fee' => 3_000.0,
            ])->etc());
    });

    it('returns correct data for scenario 4', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_4'))['lenders'])
            ->missing('nod-asset-plenti');
    });

    it('returns correct data for scenario 5', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_5'))['lenders'])
            ->has('nod-asset-plenti.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 7.24,
                'customer-rate' => 9.33,
                'term-in-months' => 48,
                'monthly-payment' => 3_314.72,
                'commission-inc-gst' => 5_200.0,
                'bank-fees' => 499.0,
                'broker-fee' => 2_500.0,
            ])->etc());
    });

    it('returns correct data for scenario 6', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_6'))['lenders'])
            ->missing('nod-asset-plenti');
    });

    it('returns correct data for scenario 7', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_7'))['lenders'])
            ->missing('nod-asset-plenti');
    });

    it('returns correct data for scenario 8', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_8'))['lenders'])
            ->missing('nod-asset-plenti');
    });

    it('returns correct data for scenario 9', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_9'))['lenders'])
            ->missing('nod-asset-plenti');
    });

    it('returns correct data for scenario 10', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_10'))['lenders'])
            ->missing('nod-asset-plenti');
    });
});
