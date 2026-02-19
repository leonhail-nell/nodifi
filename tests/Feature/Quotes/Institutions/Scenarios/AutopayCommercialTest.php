<?php

declare(strict_types=1);

use App\Quotes\Actions\RunQuote;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\Concerns\HasPayloads;
use Tests\QuoteTestCase;

uses(
    QuoteTestCase::class,
    HasPayloads::class,
)->group('Quotes', 'Quotes-Scenarios', 'Quotes-Scenarios-Commercial', 'Quotes-Autopay-Commercial');

beforeEach(function () {
    test()->travelTo('2026-02-12');
});

describe('Auto Commercial commercial scenarios', function () {
    it('returns correct data for scenario 1', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_1'))['lenders'])
            ->has('nod-asset-autopay-commercial.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 7.15,
                'customer-rate' => 7.95,
                'term-in-months' => 60,
                'monthly-payment' => 2_079.06,
                'commission-inc-gst' => 2_040.80,
                'bank-fees' => 550.0,
                'broker-fee' => 1_490.0,
            ])->etc());
    });

    it('returns correct data for scenario 2', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_2'))['lenders'])
            ->missing('nod-asset-autopay-commercial.actual-payment');
    });

    it('returns correct data for scenario 3', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_3'))['lenders'])
            ->has('nod-asset-autopay-commercial.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 12.03,
                'customer-rate' => 14.03,
                'term-in-months' => 60,
                'monthly-payment' => 1_689.87,
                'commission-inc-gst' => 3_602.0,
                'bank-fees' => 550.0,
                'broker-fee' => 1_490.0,
            ])->etc());
    });

    it('returns correct data for scenario 4', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_4'))['lenders'])
            ->missing('nod-asset-autopay-commercial.actual-payment');
    });

    it('returns correct data for scenario 5', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_5'))['lenders'])
            ->missing('nod-asset-autopay-commercial.actual-payment');
    });

    it('returns correct data for scenario 6', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_6'))['lenders'])
            ->missing('nod-asset-autopay-commercial.actual-payment');
    });

    it('returns correct data for scenario 7', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_7'))['lenders'])
            ->missing('nod-asset-autopay-commercial.actual-payment');
    });

    it('returns correct data for scenario 8', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_8'))['lenders'])
            ->missing('nod-asset-autopay-commercial.actual-payment');
    });

    it('returns correct data for scenario 9', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_9'))['lenders'])
            ->missing('nod-asset-autopay-commercial.actual-payment');
    });

    it('returns correct data for scenario 10', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/commercial_10'))['lenders'])
            ->missing('nod-asset-autopay-commercial.actual-payment');
    });
});
