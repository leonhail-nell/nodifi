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

describe('Money Tech Commercial scenarios', function () {
    it('returns correct data for scenario 1', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_1'))['lenders'])
            ->has('nod-asset-money-tech-commercial.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 8.29,
                'customer-rate' => 9.17,
                'term-in-months' => 60,
                'monthly-payment' => 2_068.09,
                'commission-inc-gst' => 2_200.0,
                'bank-fees' => 495.0,
                'broker-fee' => 990.0,
            ])->etc());
    });

    it('returns correct data for scenario 2', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_2'))['lenders'])
            ->has('nod-asset-money-tech-commercial.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 9.29,
                'customer-rate' => 10.76,
                'term-in-months' => 60,
                'monthly-payment' => 3_214.52,
                'commission-inc-gst' => 5_500.0,
                'bank-fees' => 495.0,
                'broker-fee' => 500.0,
            ])->etc());
    });

    it('returns correct data for scenario 3', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_3'))['lenders'])
            ->has('nod-asset-money-tech-commercial.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 11.79,
                'customer-rate' => 14.03,
                'term-in-months' => 60,
                'monthly-payment' => 1_611.35,
                'commission-inc-gst' => 3_850.0,
                'bank-fees' => 495.0,
                'broker-fee' => 990.0,
            ])->etc());
    });

    it('returns correct data for scenario 4', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_4'))['lenders'])
            ->has('nod-asset-money-tech-commercial.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 11.79,
                'customer-rate' => 14.03,
                'term-in-months' => 60,
                'monthly-payment' => 920.77,
                'commission-inc-gst' => 2_200.0,
                'bank-fees' => 495.0,
                'broker-fee' => 500.0,
            ])->etc());
    });

    it('returns correct data for scenario 5', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_5'))['lenders'])
            ->has('nod-asset-money-tech-commercial.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 8.29,
                'customer-rate' => 9.91,
                'term-in-months' => 48,
                'monthly-payment' => 3_264.6,
                'commission-inc-gst' => 4_290.0,
                'bank-fees' => 495.0,
                'broker-fee' => 990.0,
            ])->etc());
    });

    it('returns correct data for scenario 6', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_6'))['lenders'])
            ->missing('nod-asset-money-tech-commercial');
    });

    it('returns correct data for scenario 7', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_7'))['lenders'])
            ->has('nod-asset-money-tech-commercial.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 8.29,
                'customer-rate' => 9.73,
                'term-in-months' => 60,
                'monthly-payment' => 6_218.30,
                'commission-inc-gst' => 11_000.0,
                'bank-fees' => 495.0,
                'broker-fee' => 990.0,
            ])->etc());
    });

    it('returns correct data for scenario 8', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_8'))['lenders'])
            ->missing('nod-asset-money-tech-commercial');
    });

    it('returns correct data for scenario 9', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_9'))['lenders'])
            ->has('nod-asset-money-tech-commercial.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 11.29,
                'customer-rate' => 11.96,
                'term-in-months' => 60,
                'monthly-payment' => 880.34,
                'commission-inc-gst' => 660.0,
                'bank-fees' => 695.0,
                'broker-fee' => 100.0,
            ])->etc());
    });

    it('returns correct data for scenario 10', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_10'))['lenders'])
            ->missing('nod-asset-money-tech-commercial');
    });
});
