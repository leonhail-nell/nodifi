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

describe('Selfco Leasing commercial scenarios', function () {
    it('returns correct data for scenario 1', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_1'))['lenders'])
            ->has('nod-asset-selfco-leasing.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 7.49,
                'customer-rate' => 8.32,
                'term-in-months' => 60,
                'monthly-payment' => 2075.34,
                'commission-inc-gst' => 2_200.0,
                'bank-fees' => 495.0,
                'broker-fee' => 1_100.0,
            ])->etc());
    });

    it('returns correct data for scenario 2', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_2'))['lenders'])
            ->missing('nod-asset-selfco-leasing.actual-payment');
    });

    it('returns correct data for scenario 3', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_3'))['lenders'])
            ->has('nod-asset-selfco-leasing.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 9.99,
                'customer-rate' => 13.29,
                'term-in-months' => 60,
                'monthly-payment' => 1_639.79,
                'commission-inc-gst' => 6_160.0,
                'bank-fees' => 495.0,
                'broker-fee' => 1_100.0,
            ])->etc());
    });

    it('returns correct data for scenario 4', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_4'))['lenders'])
            ->missing('nod-asset-selfco-leasing.actual-payment');
    });

    it('returns correct data for scenario 5', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_5'))['lenders'])
            ->has('nod-asset-selfco-leasing.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 7.49,
                'customer-rate' => 9.87,
                'term-in-months' => 48,
                'monthly-payment' => 3_302.02,
                'commission-inc-gst' => 6_435.0,
                'bank-fees' => 495.0,
                'broker-fee' => 1_100.0,
            ])->etc());
    });

    it('returns correct data for scenario 6', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_6'))['lenders'])
            ->missing('nod-asset-selfco-leasing.actual-payment');
    });

    it('returns correct data for scenario 7', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_7'))['lenders'])
            ->missing('nod-asset-selfco-leasing.actual-payment');
    });

    it('returns correct data for scenario 8', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_8'))['lenders'])
            ->has('nod-asset-selfco-leasing.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 9.6,
                'customer-rate' => 9.68,
                'term-in-months' => 48,
                'monthly-payment' => 1_028.54,
                'commission-inc-gst' => 110.0,
                'bank-fees' => 495.0,
                'broker-fee' => 500.0,
            ])->etc());
    });

    it('returns correct data for scenario 9', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_9'))['lenders'])
            ->has('nod-asset-selfco-leasing.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 9.49,
                'customer-rate' => 11.56,
                'term-in-months' => 60,
                'monthly-payment' => 899.62,
                'commission-inc-gst' => 2_200.0,
                'bank-fees' => 745.0,
                'broker-fee' => 100.0,
            ])->etc());
    });

    it('returns correct data for scenario 10', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_10'))['lenders'])
            ->has('nod-asset-selfco-leasing.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 9.49,
                'customer-rate' => 9.49,
                'term-in-months' => 60,
                'monthly-payment' => 388.37,
                'commission-inc-gst' => 0.0,
                'bank-fees' => 495.0,
                'broker-fee' => 495.0,
            ])->etc());
    });
});
