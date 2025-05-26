<?php

declare(strict_types=1);

use App\Quotes\Data\Input;
use App\Quotes\Institutions\NowFinance;
use App\Quotes\Institutions\NowFinance\Calculations;
use Tests\Concerns\HasPayloads;
use Tests\QuoteTestCase;

uses(
    QuoteTestCase::class,
    HasPayloads::class,
)->group('Quotes');

beforeEach(function () {
    test()->travelTo('2025-05-23');
});

describe(NowFinance::class, function () {
    it('correctly determines maximum broker fee', function (?string $amount, float $expected) {
        expect(new Calculations(Input::fromArray([
            'amount_required' => $amount,
        ])))->getMaximumBrokerFee()->toBe($expected);
    })->with([
        '< 5,000' => ['4000', 350],
        '5,000' => ['5000', 550],
        '< 8,000' => ['7000', 550],
        '8,000' => ['8000', 880],
        '< 10,000' => ['9000', 880],
        '10,000' => ['10000', 990],
        '< 20,000' => ['15000', 990],
        '20,000' => ['20000', 1_990],
        '< 40,000' => ['37500', 1_990],
        '>= 40,000' => ['40000', 2_500],
        'No input' => ['', 350],
    ]);
});
