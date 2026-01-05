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

describe('Flexi Commercial commmercial scenarios', function () {
    it('returns correct data for scenario 1', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_1'))['lenders'])
            ->has('nod-asset-flexi-commercial.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 6.65,
                'customer-rate' => 7.51,
                'term-in-months' => 60,
                'monthly-payment' => 2_001.55,
                'commission-inc-gst' => 2_200.0,
                'bank-fees' => 495.0,
                'broker-fee' => 0.0,
            ])->etc());
    });

    it('returns correct data for scenario 2', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_2'))['lenders'])
            ->has('nod-asset-flexi-commercial.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 9.9,
                'customer-rate' => 11.38,
                'term-in-months' => 60,
                'monthly-payment' => 3_269.19,
                'commission-inc-gst' => 5_500.0,
                'bank-fees' => 495.0,
                'broker-fee' => 0.0,
            ])->etc());
    });

    it('returns correct data for scenario 3', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_3'))['lenders'])
            ->has('nod-asset-flexi-commercial.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 11.65,
                'customer-rate' => 14.34,
                'term-in-months' => 60,
                'monthly-payment' => 1_632.52,
                'commission-inc-gst' => 4_620.0,
                'bank-fees' => 495.0,
                'broker-fee' => 0.0,
            ])->etc());
    });

    it('returns correct data for scenario 4', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_4'))['lenders'])
            ->missing('nod-asset-flexi-commercial');
    });

    it('returns correct data for scenario 5', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_5'))['lenders'])
            ->has('nod-asset-flexi-commercial.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 6.65,
                'customer-rate' => 8.25,
                'term-in-months' => 48,
                'monthly-payment' => 3_178.86,
                'commission-inc-gst' => 4_290.0,
                'bank-fees' => 495.0,
                'broker-fee' => 0.0,
            ])->etc());
    });

    it('returns correct data for scenario 6', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_6'))['lenders'])
            ->missing('nod-asset-flexi-commercial');
    });

    it('returns correct data for scenario 7', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_7'))['lenders'])
            ->missing('nod-asset-flexi-commercial');
    });

    it('returns correct data for scenario 8', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_8'))['lenders'])
            ->has('nod-asset-flexi-commercial.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 14.9,
                'customer-rate' => 15.01,
                'term-in-months' => 48,
                'monthly-payment' => 1_388.3,
                'commission-inc-gst' => 110.0,
                'bank-fees' => 495.0,
                'broker-fee' => 0.0,
            ])->etc());
    });

    it('returns correct data for scenario 9', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_9'))['lenders'])
            ->has('nod-asset-flexi-commercial.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 12.40,
                'customer-rate' => 12.40,
                'term-in-months' => 60,
                'monthly-payment' => 905.25,
                'commission-inc-gst' => 0.0,
                'bank-fees' => 745.0,
                'broker-fee' => 0.0,
            ])->etc());
    });

    it('returns correct data for scenario 10', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_10'))['lenders'])
            ->missing('nod-asset-flexi-commercial');
    });
});
