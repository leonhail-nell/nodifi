<?php

declare(strict_types=1);

use App\Quotes\Data\Input;
use App\Quotes\Institutions\WisrPL;
use App\Quotes\Institutions\WisrPL\Calculations;
use Tests\Concerns\HasPayloads;
use Tests\QuoteTestCase;

uses(
    QuoteTestCase::class,
    HasPayloads::class
)->group('Quotes', 'Quotes-Wisr-PL');

describe(WisrPL::class, function () {
    it('returns correct maximum broker fee based on amount required', function (?float $amountRequired, float $expected) {
        expect(new Calculations(Input::fromArray([
            'amount_required' => $amountRequired,
        ]))->getMaximumBrokerFee())->toBe($expected);
    })->with([
        'amount 50k and above' => [50_000, 2_500],
        'amount between 20k and 49,999' => [20_000, 2_000],
        'amount below 20k' => [10_000, 990],
        'Extremely large inputs' => [999_999_999, 2_500],
        'Negative inputs' => [-50_000, 990],
        'Empty inputs' => [0, 990],
        'Missing inputs' => [null, 990],
    ]);
});
