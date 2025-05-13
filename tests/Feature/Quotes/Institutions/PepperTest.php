<?php

declare(strict_types=1);

use App\Quotes\Data\Input;
use App\Quotes\Enums\Pepper\AssetCategory;
use App\Quotes\Institutions\Pepper\Calculations as PepperCalculations;
use Tests\Concerns\HasPayloads;
use Tests\QuoteTestCase;

uses(
    QuoteTestCase::class,
    HasPayloads::class,
)->group('Quotes');

beforeEach(function () {
    test()->travelTo('2025-04-28');
});

describe(PepperCalculations::class, function () {
    it('correctly gets the asset category', function (
        string $assetType,
        string $subAssetType,
        AssetCategory $expected,
    ) {
        $pepper = new PepperCalculations(Input::fromArray([
            'asset_type' => $assetType,
            'sub_asset_type' => $subAssetType,
        ])->toArray(), []);

        expect($pepper)->getAssetCategory()->toBe($expected);
    })->with([
        'Prime' => ['Motor Vehicle', '', AssetCategory::Prime],
        'Secondary' => ['Other Equipment', 'Industrial Plant - Lathes, Presses, etc', AssetCategory::Secondary],
        'Tertiary' => ['Other Equipment', 'Medical Equipment', AssetCategory::Tertiary],
        'No inputs' => ['', '', AssetCategory::Prime],
    ]);

    it('correctly gets the asset chart', function (
        string $assetType,
        string $subAssetType,
        string $expected,
    ) {
        $pepper = new PepperCalculations(Input::fromArray([
            'asset_type' => $assetType,
            'sub_asset_type' => $subAssetType,
        ])->toArray(), []);

        expect($pepper)->getRateChart()->toBe($expected);
    })->with([
        'Prime - A' => ['Motor Vehicle', '', 'A'],
        'Secondary - B' => ['Other Equipment', 'Industrial Plant - Lathes, Presses, etc', 'B'],
        'Tertiary - C' => ['Other Equipment', 'Medical Equipment', 'C'],
        'No inputs - A' => ['', '', 'A'],
    ]);
});
