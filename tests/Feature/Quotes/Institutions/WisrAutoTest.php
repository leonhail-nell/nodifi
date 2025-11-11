<?php

declare(strict_types=1);

use App\Quotes\Actions\RunQuote;
use App\Quotes\Data\Input;
use App\Quotes\Institutions\WisrAuto;
use App\Quotes\Institutions\WisrAuto\Calculations;
use App\Quotes\Institutions\WisrAuto\Enums\AgeRange;
use App\Quotes\Institutions\WisrAuto\Enums\CategoryType;
use App\Quotes\Institutions\WisrAuto\Enums\CreditScoreRange;
use App\Quotes\Models\Rates\WisrAutoBaseRate;
use Tests\Concerns\HasPayloads;
use Tests\QuoteTestCase;

uses(
    QuoteTestCase::class,
    HasPayloads::class
)->group('Quotes', 'Quotes-Wisr-Auto');

describe(WisrAuto::class, function () {
    it('correctly handles null credit score range', function () {
        test()->travelTo('2025-03-03');

        WisrAutoBaseRate::query()->delete();
        WisrAutoBaseRate::create([
            'category' => CategoryType::HomeOwner,
            'credit_score' => CreditScoreRange::OverFourHundredFifty,
            'age' => AgeRange::ZeroToOneYears,
            'rate' => 8.74,
        ]);

        $output = app(RunQuote::class)($this->fixture('quotes/wisr-negative-base-rate-20250303'));

        expect($output)
            ->lenders->toHaveKey('nod-asset-wisr-auto')
            ->lenders->{'nod-asset-wisr-auto'}->{'actual-payment'}->{'base-rate'}->toBe(7.74);
    });

    it('correctly get discount applied', function (
        string $assetBroker,
        ?float $customerDiscountRate,
        ?float $discountApplied,
    ) {
        $wisr = new Calculations(Input::fromArray([
            'asset_broker' => $assetBroker,
            'customer_discount_rate' => $customerDiscountRate,
        ]), ['requested_broker_fee' => 100]);

        expect($wisr->getDiscountApplied())->toBe($discountApplied);
    })->with([
        'Non-asset broker' => ['No', 0.0, 1.0],
        'Asset broker with customer discount rate less than 2%' => ['Yes', 1.0, 1.0],
        'Asset broker with customer discount rate greater than 2%' => ['Yes', 5.0, 2.0],
    ]);

    it('correctly determines initial allowable term age', function (string $year, int $expected) {
        test()->travelTo('2025-05-20');

        expect(new Calculations(Input::fromArray([
            'vehicle_year' => $year,
        ])))->getInitialAllowableTermAge()->toBe($expected);
    })->with([
        'New car' => ['2025', 84],
        'Older car' => ['2015', 84],
        '14 years old' => ['2011', 60],
        '16 years old' => ['2009', 36],
        '18 years old' => ['2007', 0],
    ]);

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
