<?php

declare(strict_types=1);

use App\Quotes\Actions\RunQuote;
use App\Quotes\Data\Input;
use App\Quotes\Institutions\AMMF;
use App\Quotes\Models\Rates\AmmfBaseRate;
use Tests\Concerns\HasPayloads;
use Tests\QuoteTestCase;

uses(
    QuoteTestCase::class,
    HasPayloads::class,
)->group('Quotes');

beforeEach(function () {
    test()->travelTo('2025-03-13');
});

describe(AMMF::class, function () {
    it('should be quotable', function () {
        AmmfBaseRate::query()->delete();
        AmmfBaseRate::create([
            'asset_type' => 'Consumer Marine & Motorcycle',
            'criteria' => 'Standard',
            'amount' => 'Over $35,000',
            'rate' => '12.45',
        ]);
        $output = app(RunQuote::class)($this->fixture('quotes/payloads/ammf-quote-14-test-20250313'));

        expect($output)
            ->lenders->toHaveKey('nod-asset-ammf')
            ->lenders->{'nod-asset-ammf'}->{'actual-payment'}->{'base-rate'}->toBe(10.95);
    });

    it('correctly identifies the criteria rate', function (?int $creditScoreRange, string $criteria) {
        $ammf = new AMMF(Input::fromArray([
            'has_credit_score' => true,
            'credit_score_range' => $creditScoreRange,
        ]));

        expect($ammf->getCriteriaRate()->value)->toBe($criteria);
    })->with([
        'No credit score' => [null, 'Standard'],
        'Zero credit score' => [0, 'Standard'],
        '499 credit score' => [499, 'Limited'],
        '670 credit score' => [670, 'Standard'],
        '750 credit score' => [750, 'Prime'],
        '1050 credit score' => [1050, 'Prime Plus'],
    ]);

    it('correctly identifies criteria rate for jetski and new vehicle', function () {
        $ammf = new AMMF(Input::fromArray([
            'vehicle_condition' => 'New',
            'credit_score_range' => null,
            'asset_type' => 'Leisure Goods',
            'sub_asset_type' => 'Jetski',
        ]));

        expect($ammf->getCriteriaRate()->value)->toBe('Prime Plus');
    });

    it('correctly gets the adjusted acceptable age term', function (
        string $assetType,
        string $subAssetType,
        int $vehicleYear,
        int $termRequested,
        string $vehicleCondition,
        string $propertyOwner,
        int $naf,
        int $expected,
    ) {
        $ammf = new AMMF(Input::fromArray([
            'asset_type' => $assetType,
            'sub_asset_type' => $subAssetType,
            'term_requested' => $termRequested,
            'vehicle_year' => $vehicleYear,
            'vehicle_condition' => $vehicleCondition,
            'property_owner' => $propertyOwner,
            'amount_required' => $naf,
        ]));

        expect($ammf->getActualTerm())->toBe($expected);
    })->with([
        'Motor Vehicle' => ['Motor Vehicle', '', 2024, 48, 'New', 'Yes', 50000, 48],
        'Jetski - Property Owner' => ['Leisure Goods', 'Jetski', 2021, 60, 'New', 'Yes', 50000, 60],
        'Jetski - Non Property Owner' => ['Leisure Goods', 'Jetski', 2024, 84, 'New', 'No', 50000, 60],
        'Motorbike - New' => ['Leisure Goods', 'Motorbike - Road Registered', 2024, 84, 'New', 'Yes', 25000, 84],
        'Motorbike - Used' => ['Leisure Goods', 'Motorbike - Road Registered', 2024, 84, 'Used', 'Yes', 25000, 60],
        'No Inputs' => ['', '', 0, 0, '', '', 0, 0],
    ]);
});
