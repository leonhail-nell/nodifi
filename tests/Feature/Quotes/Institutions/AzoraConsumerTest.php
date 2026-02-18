<?php

declare(strict_types=1);

use App\Enums\YesNo;
use App\Quotes\Data\Input;
use App\Quotes\Institutions\AzoraConsumer\Calculations;
use App\Quotes\Institutions\AzoraConsumer\Enums\CreditScore;
use Illuminate\Support\Facades\Date;
use Tests\Concerns\HasPayloads;
use Tests\QuoteTestCase;

uses(
    QuoteTestCase::class,
    HasPayloads::class,
)->group('Quotes');

beforeEach(function () {
    test()->travelTo('2026-01-29');
});

describe(Calculations::class, function () {
    it('correctly gets the max lend', function (
        int $clientAge,
        YesNo $previousBankrupt,
        int $creditScore,
        int $expected,
    ) {
        $azora = new Calculations(Input::fromArray([
            'client_age' => $clientAge,
            'previous_bankrupt' => $previousBankrupt->value,
            'credit_score_range' => $creditScore,
        ]));

        expect($azora->getMaxLend())->toBe($expected);
    })->with([
        'Credit Score is 800' => [30, YesNo::No, 800, 100000],
        'Client is Bankrupt' => [30, YesNo::Yes, 800, 75000],
        'Client Age is less than 25' => [24, YesNo::No, 800, 35000],
        'Credit Score is 500' => [30, YesNo::No, 500, 50000],
        'Credit Score is 350' => [30, YesNo::No, 350, 35000],
        'Credit Score is 1' => [30, YesNo::No, 1, 25000],
        'Credit Score is 0' => [30, YesNo::No, 0, 50000],
    ]);

    it('correctly gets the credit score range', function (
        YesNo $previousBankrupt,
        int $creditScore,
        CreditScore $expected,
    ) {
        $azora = new Calculations(Input::fromArray([
            'previous_bankrupt' => $previousBankrupt->value,
            'credit_score_range' => $creditScore,
        ]));

        expect($azora->getCreditScore())->toBe($expected);
    })->with([
        'Credit Score is 850' => [YesNo::No, 850, CreditScore::Excellent],
        'Credit Score is 750' => [YesNo::No, 750, CreditScore::VeryGood],
        'Credit Score is 630' => [YesNo::No, 630, CreditScore::Good],
        'Credit Score is 510' => [YesNo::No, 510, CreditScore::Fair],
        'Credit Score is 0' => [YesNo::No, 0, CreditScore::Fair],
        'Credit Score is 300' => [YesNo::No, 300, CreditScore::VeryPoor],
        'Previous Bankrupt' => [YesNo::Yes, 0, CreditScore::Bankrupt],
    ]);

    it('correctly gets the maximum term', function (
        string $vehicleYear,
        int $creditScore,
        int $expected,
    ) {
        $azora = new Calculations(Input::fromArray([
            'vehicle_year' => $vehicleYear,
            'credit_score_range' => $creditScore,
        ]));

        expect($azora->getMaxTerm())->toBe($expected);
    })->with([
        'Vehicle age is less than 14 years' => [Date::now()->subYears(14)->format('Y'), 800, 72],
        'Vehicle age is less than 15 years' => [Date::now()->subYears(15)->format('Y'), 800, 60],
        'Low credit score and new vehicle' => [Date::now()->format('Y'), 300, 60],
        'Low credit score and vehicle age is less than 25 years' => [Date::now()->subYears(25)->format('Y'), 300, 0],
        'Vehicle age is less than 5 years' => [Date::now()->subYears(5)->format('Y'), 650, 84],
    ]);
});
