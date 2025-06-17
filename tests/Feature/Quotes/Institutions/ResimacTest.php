<?php

declare(strict_types=1);

use App\Quotes\Actions\RunQuote;
use App\Quotes\Data\Input;
use App\Quotes\Institutions\Resimac;
use App\Quotes\Institutions\Resimac\Calculations;
use App\Quotes\Institutions\Resimac\KnockOuts;
use App\Quotes\Models\Rates\ResimacBaseRate;
use Tests\Concerns\HasPayloads;
use Tests\QuoteTestCase;

uses(
    QuoteTestCase::class,
    HasPayloads::class,
)->group('Quotes');

describe(Resimac::class, function () {
    it('correctly match rates', function () {
        test()->travelTo('2025-03-11');

        ResimacBaseRate::query()->delete();
        ResimacBaseRate::create([
            'category' => 'Primary Assets',
            'loan_size' => '$5 - $250k',
            'rate' => 8.49,
        ]);

        $output = app(RunQuote::class)($this->fixture('quotes/payloads/resimac-quote-1-test-20250311'));

        expect($output)
            ->lenders->toHaveKey('nod-asset-resimac')
            ->lenders->{'nod-asset-resimac'}->{'actual-payment'}->{'base-rate'}->toBe(10.49);
    });

    it('correctly assess prime mover property owner knockouts', function (
        string $assetType,
        string $subAssetType,
        string $propertyOwner,
        string $assessment,
    ) {
        $input = Input::fromArray([
            'asset_type' => $assetType,
            'sub_asset_type' => $subAssetType,
            'property_owner' => $propertyOwner,
        ]);
        $calculations = new Calculations($input);
        $resimacKnockout = new KnockOuts($input, $calculations);

        $resimacKnockout->assessPrimeMoverPropertyOwner();

        expect($resimacKnockout->summary())->{'primeMoverPropertyOwner'}->toBe($assessment);
    })->with([
        'Prime Mover assets with property owner' => ['Heavy Vehicles', 'Prime Mover', 'Yes', 'Pass'],
        'Prime Mover assets with non property owner' => ['Heavy Vehicles', 'Prime Mover', 'No', 'Fail'],
        'Non Prime Mover assets' => ['Motor Vehicle', '', 'Yes', 'Pass'],
    ]);

    it('correctly include the electic vehicle in the rate loadings and discounts', function (
        string $electricVehicle,
        float $expected,
    ) {
        $resimac = new Calculations(Input::fromArray([
            'electric_vehicle' => $electricVehicle,
        ]));
        expect($resimac->getRateLoadings())->toBe($expected);
    })->with([
        'Full Electric' => ['Full Electric', -0.1],
        'Not Electric Vehicle' => ['No', 0.0],
        'Plug-in Hybrid' => ['Plug-in Hybrid', 0.0],
        'No inputs' => ['', 0.0],
    ]);
});
