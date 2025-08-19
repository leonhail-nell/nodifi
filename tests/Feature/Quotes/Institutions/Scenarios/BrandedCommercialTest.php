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

describe('Branded commmercial scenarios', function () {
    it('returns correct data for scenario 1', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_1'))['lenders'])
            ->has('nod-asset-branded-commercial.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 7.45,
                'customer-rate' => 8.9,
                'term-in-months' => 60,
                'monthly-payment' => 881.08,
                'commission-inc-gst' => 2_200.0,
                'bank-fees' => 556.0,
                'broker-fee' => 1_650.0,
            ])->etc());
    });

    it('returns correct data for scenario 2', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_2'))['lenders'])
            ->has('nod-asset-branded-commercial.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 9.4,
                'customer-rate' => 10.66,
                'term-in-months' => 60,
                'monthly-payment' => 2_759.4,
                'commission-inc-gst' => 5_500.0,
                'bank-fees' => 556.0,
                'broker-fee' => 500.0,
            ])->etc());
    });

    it('returns correct data for scenario 3', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_3'))['lenders'])
            ->missing('nod-asset-branded-commercial');
    });

    it('returns correct data for scenario 4', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_4'))['lenders'])
            ->missing('nod-asset-branded-commercial');
    });

    it('returns correct data for scenario 5', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_5'))['lenders'])
            ->has('nod-asset-branded-commercial.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 8.69,
                'customer-rate' => 10.0,
                'term-in-months' => 48,
                'monthly-payment' => 3_333.37,
                'commission-inc-gst' => 3_103.14,
                'bank-fees' => 556.0,
                'broker-fee' => 1_650.0,
            ])->etc());
    });

    it('returns correct data for scenario 6', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_6'))['lenders'])
            ->missing('nod-asset-branded-commercial');
    });

    it('returns correct data for scenario 7', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_7'))['lenders'])
            ->has('nod-asset-branded-commercial.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 7.45,
                'customer-rate' => 13.0,
                'term-in-months' => 60,
                'monthly-payment' => 1_124.28,
                'commission-inc-gst' => 7_849.25,
                'bank-fees' => 556.0,
                'broker-fee' => 1_650.0,
            ])->etc());
    });

    it('returns correct data for scenario 8', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_8'))['lenders'])
            ->missing('nod-asset-branded-commercial');
    });

    it('returns correct data for scenario 9', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_9'))['lenders'])
            ->has('nod-asset-branded-commercial.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 10.1,
                'customer-rate' => 12.0,
                'term-in-months' => 60,
                'monthly-payment' => 912.37,
                'commission-inc-gst' => 1_908.16,
                'bank-fees' => 556.0,
                'broker-fee' => 100.0,
            ])->etc());
    });

    it('returns correct data for scenario 10', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_10'))['lenders'])
            ->has('nod-asset-branded-commercial.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 9.19,
                'customer-rate' => 9.19,
                'term-in-months' => 84,
                'monthly-payment' => 348.72,
                'commission-inc-gst' => 0.0,
                'bank-fees' => 556.0,
                'broker-fee' => 495.0,
            ])->etc());
    });
});
