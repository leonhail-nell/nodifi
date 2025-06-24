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

    it('correctly determines rate column', function (
        ?int $vehicleYear,
        ?string $vehileCondition,
        string $expected,
    ) {
        expect(new Calculations(Input::fromArray([
            'vehicle_year' => $vehicleYear,
            'vehicle_condition' => $vehileCondition,
        ])))->getRatesColumn()->value->toBe($expected);
    })->with([
        'New' => [2025, 'New', 'New'],
        'Less than 2 years' => [2024, 'Used', '<2 years'],
        '2 to 4 years' => [2022, 'Used', '2-4 Years'],
        '5 years' => [2018, 'Used', '5+ Years'],
        'No input' => [null, null, '<2 years'],
    ]);
});
