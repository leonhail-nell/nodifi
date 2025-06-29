<?php

declare(strict_types=1);

use App\Quotes\Data\Input;
use App\Quotes\Institutions\Capital;
use Tests\Concerns\HasPayloads;
use Tests\QuoteTestCase;

uses(
    QuoteTestCase::class,
    HasPayloads::class
)->group('Quotes');

describe(Capital::class, function () {
    it('correctly max age at the end of term', function (
        string $assetType,
        int $expected,
    ) {
        $capital = new Capital(Input::fromArray([
            'asset_type' => $assetType,
        ]));

        expect($capital->getMaxAgeAtEOTAsset())->toBe($expected);
    })->with([
        'Primary Assets' => ['Yellow Goods', 18],
        'Motor Vehicle' => ['Motor Vehicle', 15],
        'Secondary Assets' => ['Leisure Goods', 15],
        'No inputs' => ['', 15],
    ]);

    it('correctly assess low doc loan size by chart', function (
        string $assetType,
        string $subAssetType,
        int $naf,
        bool $expected,
    ) {
        $capital = new Capital(Input::fromArray([
            'asset_type' => $assetType,
            'sub_asset_type' => $subAssetType,
            'amount_required' => $naf,
            'vehicle_condition' => 'New',
        ]));

        expect($capital->getLowDocLoanSizeByChart())->toBe($expected);
    })->with([
        'Primary Assets less than 150k' => ['Yellow Goods', '', 110_000, true],
        'Motor Vehicle less than 150k' => ['Motor Vehicle', '', 110_000, true],
        'Secondary Assets less than 120k' => ['Other Equipment', 'Industrial Plant - Lathes, Presses, etc', 100_000, true],
        'Tertiary Assets less than 100k' => ['Other Equipment', 'Solar Equipment', 50_000, true],
        'No inputs' => ['', '', 0, true],
    ]);

    it('correctly assess motor vehicle purchase price', function (
        string $assetType,
        int $purchasePrice,
        bool $expected,
    ) {
        $capital = new Capital(Input::fromArray([
            'asset_type' => $assetType,
            'vehicle_purchase_price' => $purchasePrice,
        ]));

        expect($capital->exceedsMaxAllowedMotorVehiclePrice())->toBe($expected);
    })->with([
        'Motor Vehicle less than 250k' => ['Motor Vehicle', 210_000, true],
        'Motor Vehicle more than 250k' => ['Motor Vehicle', 310_000, false],
        'Yellow Goods asset type' => ['Yellow Goods', 300_000, true],
        'No inputs' => ['', 0, true],
    ]);
});
