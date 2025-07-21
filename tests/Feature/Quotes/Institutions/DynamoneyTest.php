<?php

declare(strict_types=1);

use App\Quotes\Data\Input;
use App\Quotes\Institutions\Dynamoney;
use App\Quotes\Institutions\Dynamoney\Calculations;
use App\Quotes\Institutions\Dynamoney\KnockOuts;
use App\Quotes\Models\Rates\DynamoneyBaseRate;
use Tests\Concerns\HasPayloads;
use Tests\QuoteTestCase;

uses(
    QuoteTestCase::class,
    HasPayloads::class,
)->group('Quotes');

describe(Dynamoney::class, function () {
    it('correctly include a non property owner in the rate loadings', function (
        string $propertyOwner,
        float $expected,
    ) {
        $dynamoney = new Calculations(Input::fromArray([
            'property_owner' => $propertyOwner,
        ]));
        expect($dynamoney->getRateLoadingsTable())->{'Non-property owner'}->toBe($expected);
    })->with([
        'Non property owner' => ['No', 1.25],
        'A property owner' => ['Yes', 0.0],
        'No inputs' => ['', 1.25],
    ]);

    it('correctly assess full doc knockouts', function (
        string $businessIncomeVerificationMethod,
        int $creditScore,
        float $depositPercentage,
        string $assessment,
    ) {
        $dynamoneyKnockout = new KnockOuts();

        $dynamoneyKnockout->assessFullDoc($businessIncomeVerificationMethod, $creditScore, $depositPercentage);

        expect($dynamoneyKnockout->summary())->{'fullDoc'}->toBe($assessment);
    })->with([
        'Full Documentation with credit score' => ['Full Documentation', 450, 1.0, 'Pass'],
        'Full Documentation with high credit score' => ['Full Documentation', 650, 1.0, 'Pass'],
        'Full Documentation with low deposit percentage' => ['Full Documentation', 450, 0.10, 'Fail'],
        'Self Documentation' => ['Self Documentation', 450, 0.10, 'Pass'],
        'Lite Documentation' => ['Lite Documentation', 450, 0.10, 'Pass'],
        'No inputs' => ['', 0, 0.0, 'Pass'],
    ]);

    it('correctly gets rate chart selection', function (
        string $assetType,
        string $subAssetType,
        int $expected,
    ) {
        $dynamoney = new Calculations(Input::fromArray([
            'asset_type' => $assetType,
            'sub_asset_type' => $subAssetType,
        ]));
        expect($dynamoney->getRateChartSelection())->toBe($expected);
    })->with([
        'Tier 1' => ['Motor Vehicle', '', 5],
        'Tier 2' => ['Heavy Vehicles', 'Camper Trailer', 1],
        'Tier 3' => ['Other Equipment', 'Solar Equipment', 2],
        'Tier 4' => ['Other Equipment', 'Computer Hardware', 3],
        'No inputs' => ['', '', 0],
    ]);

    it('correctly include yellow goods asset type in the rate loadings', function (
        string $assetType,
        float $expected,
    ) {
        $dynamoney = new Calculations(Input::fromArray([
            'asset_type' => $assetType,
        ]));
        expect($dynamoney->getRateLoadingsTable())->{'Yellow Goods'}->toBe($expected);
    })->with([
        'Yellow Goods asset' => ['Yellow Goods', 0.5],
        'Non Yellow Goods asset' => ['Motor Vehicle', 0.0],
        'No inputs' => ['', 0.0],
    ]);

    it('correctly gets the lender rate in the brokerage loading', function () {
        DynamoneyBaseRate::query()->delete();
        DynamoneyBaseRate::create([
            'category' => 'Tier 2',
            'type' => null,
            'term' => 'New',
            'rate' => '7.79',
        ]);

        $dynamoney = new Calculations(Input::fromArray($this->fixture('quotes/payloads/dynamoney-input-test-20250716')));
        expect($dynamoney->getBrokerageLoading('lender_rate'))
            ->toBe(10.04);
    });

    it('qualifies promo rate', function (
        int $gst,
        string $assetType,
        string $subAssetType,
        bool $expected,
    ) {
        $dynamoney = new Calculations(Input::fromArray([
            'gst_registered_term' => $gst,
            'asset_type' => $assetType,
            'sub_asset_type' => $subAssetType,
        ]));

        expect($dynamoney->qualifiesForPromoRate())
            ->toBe($expected);
    })->with([
        'Happy inputs' => [6, 'Motor Vehicle', '', true],
        'Bad inputs' => [4, 'Motor Vehicle', '', false],
        'No inputs' => [0, '', '', false],
    ]);
});
