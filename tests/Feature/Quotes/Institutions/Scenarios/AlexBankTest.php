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
    test()->travelTo('2025-05-20');
});

describe('Alex Bank scenarios', function () {
    it('returns correct data for scenario 1', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_1'))['lenders'])
            ->has('nod-asset-alex-bank.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 8.74,
                'customer-rate' => 8.74,
                'term-in-months' => 36,
                'monthly-payment' => 2_876.28,
                'commission-inc-gst' => 2_250.0,
                'bank-fees' => 295.0,
                'broker-fee' => 500.0,
            ])->etc());
    });

    it('returns correct data for scenario 2', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_2'))['lenders'])
            ->missing('nod-asset-alex-bank');
    });

    it('returns correct data for scenario 3', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_3'))['lenders'])
            ->missing('nod-asset-alex-bank');
    });

    it('returns correct data for scenario 4', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_4'))['lenders'])
            ->has('nod-asset-alex-bank.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 16.24,
                'customer-rate' => 16.24,
                'term-in-months' => 84,
                'monthly-payment' => 1_039.85,
                'commission-inc-gst' => 1_250.0,
                'bank-fees' => 295.0,
                'broker-fee' => 1_700.0,
            ])->etc());
    });

    it('returns correct data for scenario 5', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_5'))['lenders'])
            ->missing('nod-asset-alex-bank');
    });

    it('returns correct data for scenario 6', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_6'))['lenders'])
            ->has('nod-asset-alex-bank.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 7.99,
                'customer-rate' => 7.99,
                'term-in-months' => 60,
                'monthly-payment' => 1_049.97,
                'commission-inc-gst' => 1_250.0,
                'bank-fees' => 295.0,
                'broker-fee' => 1_500.0,
            ])->etc());
    });

    it('returns correct data for scenario 7', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_7'))['lenders'])
            ->missing('nod-asset-alex-bank');
    });

    it('returns correct data for scenario 8', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_8'))['lenders'])
            ->has('nod-asset-alex-bank.actual-payment', fn (AssertableJson $json) => $json->whereAll([
                'base-rate' => 16.74,
                'customer-rate' => 16.74,
                'term-in-months' => 84,
                'monthly-payment' => 1_669.22,
                'commission-inc-gst' => 2_000.0,
                'bank-fees' => 295.0,
                'broker-fee' => 1_990.0,
            ])->etc());
    });

    it('returns correct data for scenario 9', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_9'))['lenders'])
            ->missing('nod-asset-alex-bank');
    });

    it('returns correct data for scenario 10', function () {
        AssertableJson::fromArray(app(RunQuote::class)($this->fixture('quotes/consumer_10'))['lenders'])
            ->missing('nod-asset-alex-bank');
    });
});
