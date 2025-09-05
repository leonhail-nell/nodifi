<?php

declare(strict_types=1);

use App\Quotes\Data\Input;
use App\Quotes\Institutions\PlentiAutoMortgage;
use App\Quotes\Institutions\PlentiAutoMortgage\Calculations;
use App\Quotes\Institutions\PlentiAutoMortgage\KnockOuts;
use Tests\Concerns\HasPayloads;
use Tests\QuoteTestCase;

uses(
    QuoteTestCase::class,
    HasPayloads::class,
)->group('Quotes');

describe(PlentiAutoMortgage::class, function () {
    it('correctly gets caravan non asset backed rate add on', function (
        string $assetType,
        string $subAssetType,
        string $propertyOwner,
        float $expected,
    ) {
        $plentiAutoMortgage = new Calculations(Input::fromArray([
            'asset_type' => $assetType,
            'sub_asset_type' => $subAssetType,
            'property_owner' => $propertyOwner,
        ]));

        expect($plentiAutoMortgage->getRateLoadings())->{'Caravan (non asset backed)'}->toBe($expected);
    })->with([
        'Camper Trailer' => ['Leisure Goods', 'Camper Trailer', 'No', .75],
        'Caravan' => ['Leisure Goods', 'Caravan', 'No', .75],
        'Motorhome' => ['Leisure Goods', 'Motorhome', 'No', .75],
        'Caravan with property owner' => ['Leisure Goods', 'Caravan', 'Yes', 0.0],
        'Motorbike' => ['Leisure Goods', 'Motorbike - Road Registered', 'No', 0.0],
        'Motor Vehicle' => ['Motor Vehicle', '', 'Yes', 0.0],
        'No inputs' => ['', '', '', 0.0],
    ]);

    it('correctly gets motorbike rate add on', function (
        string $assetType,
        string $subAssetType,
        float $expected,
    ) {
        $plentiAutoMortgage = new Calculations(Input::fromArray([
            'asset_type' => $assetType,
            'sub_asset_type' => $subAssetType,
        ]));

        expect($plentiAutoMortgage->getRateLoadings())->{'Motorbike'}->toBe($expected);
    })->with([
        'Motorbike' => ['Leisure Goods', 'Motorbike - Road Registered', 1.0],
        'Camper Trailer' => ['Leisure Goods', 'Camper Trailer', 0.0],
        'Caravan' => ['Leisure Goods', 'Caravan', 0.0],
        'Motorhome' => ['Leisure Goods', 'Motorhome', 0.0],
        'Motor Vehicle' => ['Motor Vehicle', '', 0.0],
        'No inputs' => ['', '', 0.0],
    ]);

    it('correctly gets electric vehicle discount rate add on', function (
        string $electricVehicle,
        float $expected,
    ) {
        $plentiAutoMortgage = new Calculations(Input::fromArray([
            'electric_vehicle' => $electricVehicle,
        ]));

        expect($plentiAutoMortgage->getRateLoadings())->{'Electric Vehicle Discount'}->toBe($expected);
    })->with([
        'Full Electric' => ['Full Electric', -.5],
        'Not Electric Vehicle' => ['No', 0.0],
        'Plug-in Hybrid' => ['Plug-in Hybrid', 0.0],
        'No inputs' => ['', 0.0],
    ]);
    
    it('correctly assesses employment', function (
        ?string $employmentType,
        ?int $termCurrentEmployment,
        string $expected,
    ) {
        $calc = new Calculations(Input::fromArray([
            'employment_type' => $employmentType,
            'term_current_employment' => $termCurrentEmployment,
        ]));
        $knockouts = new KnockOuts();
        $knockouts->assessEmployment($calc->getEmploymentRequirements());

        expect($knockouts->summary())->{'employment'}->toBe($expected);
    })->with([
        'Full time with 2 years employment' => ['Full Time', 2, 'Pass'],
        'Part time with 3 years employment' => ['Part Time', 3, 'Pass'],
        'Casual with 6 years employment' => ['Casual', 6, 'Pass'],
        'Self Employed with 12 years employment' => ['Self Employed - Company', 12, 'Pass'],
        'Full time with 1 year employment' => ['Full Time', 1, 'Fail'],
        'Zero input' => ['Full Time', 0, 'Pass'],
        'Empty input' => [null, null, 'Pass'],
        'Negative input' => ['Full Time', -34, 'Pass'],
        'Extremely large input' => ['Full Time', 9999999, 'Pass'],
        'Missing field' => [null, 6, 'Pass'],
    ]);
});
