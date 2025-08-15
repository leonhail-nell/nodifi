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

describe('Capital scenarios', function () {
    it('returns correct data for scenario 1', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_1'))['lenders'])
            ->has('nod-asset-capital.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 7.99,
                'customer-rate' => 9.32,
                'term-in-months' => 60,
                'monthly-payment' => 826.03,
                'commission-inc-gst' => 2_200.0,
                'bank-fees' => 250.0,
                'broker-fee' => 250.0,
            ])->etc());
    });

    it('returns correct data for scenario 2', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_2'))['lenders'])
            ->has('nod-asset-capital.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 7.99,
                'customer-rate' => 9.16,
                'term-in-months' => 60,
                'monthly-payment' => 2_607.7,
                'commission-inc-gst' => 5_500.0,
                'bank-fees' => 250.0,
                'broker-fee' => 250.0,
            ])->etc());
    });

    it('returns correct data for scenario 3', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_3'))['lenders'])
            ->has('nod-asset-capital.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 8.74,
                'customer-rate' => 10.43,
                'term-in-months' => 60,
                'monthly-payment' => 1_512.77,
                'commission-inc-gst' => 3_102.0,
                'bank-fees' => 250.0,
                'broker-fee' => 250.0,
            ])->etc());
    });

    it('returns correct data for scenario 4', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_4'))['lenders'])
            ->missing('nod-asset-capital');
    });

    it('returns correct data for scenario 5', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_5'))['lenders'])
            ->has('nod-asset-capital.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 7.49,
                'customer-rate' => 9.1,
                'term-in-months' => 48,
                'monthly-payment' => 3_229.22,
                'commission-inc-gst' => 4_306.5,
                'bank-fees' => 250.0,
                'broker-fee' => 250.0,
            ])->etc());
    });

    it('returns correct data for scenario 6', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_6'))['lenders'])
            ->missing('nod-asset-capital');
    });

    it('returns correct data for scenario 7', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_7'))['lenders'])
            ->missing('nod-asset-capital');
    });

    it('returns correct data for scenario 8', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_8'))['lenders'])
            ->missing('nod-asset-capital');
    });

    it('returns correct data for scenario 9', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_9'))['lenders'])
            ->has('nod-asset-capital.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 9.24,
                'customer-rate' => 10.94,
                'term-in-months' => 60,
                'monthly-payment' => 879.26,
                'commission-inc-gst' => 1_782.0,
                'bank-fees' => 400.0,
                'broker-fee' => 250.0,
            ])->etc());
    });

    it('returns correct data for scenario 10', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_10'))['lenders'])
            ->has('nod-asset-capital.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 8.24,
                'customer-rate' => 8.24,
                'term-in-months' => 60,
                'monthly-payment' => 336.88,
                'commission-inc-gst' => 0.0,
                'bank-fees' => 250.0,
                'broker-fee' => 250.0,
            ])->etc());
    });
});
