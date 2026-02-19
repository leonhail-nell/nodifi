<?php

declare(strict_types=1);

use App\Quotes\Data\Input;
use App\Quotes\Institutions\Angle\Calculations;
use App\Quotes\Institutions\Angle\KnockOuts;
use Tests\Concerns\HasPayloads;
use Tests\QuoteTestCase;

uses(
    QuoteTestCase::class,
    HasPayloads::class,
)->group('Quotes');

describe(Calculations::class, function () {
    it('correctly identifies rate column', function (
        string $assetType,
        string $subAssetType,
        int $abn,
        int $gst,
        string $residentialStatus,
        mixed $creditScore,
        string $employmentType,
        int $vehicleYear,
        string $expected,
    ) {
        test()->travelTo('2025-05-06');

        $angle = new Calculations(Input::fromArray([
            'asset_type' => $assetType,
            'sub_asset_type' => $subAssetType,
            'abn_registered_term' => $abn,
            'gst_registered_term' => $gst,
            'residential_status' => $residentialStatus,
            'has_credit_score' => true,
            'credit_score_range' => $creditScore,
            'employment_type' => $employmentType,
            'vehicle_year' => $vehicleYear,
        ]));

        expect($angle->getRateColumn()->value)->toBe($expected);
    })->with([
        'ABN >2years, <1 or no GST' => ['Motor Vehicle', '', 2, 0, 'Mortgage - Owner Occupied', 900, 'Full Time', 2020, 'ABN > 2 years, < 1 year or no GST'],
        'ABN >2 - EOT 10' => ['Motor Vehicle', '', 4, 4, 'Renter - Agent', 500, 'Full Time', 2025, 'ABN > 2 - EOT 10'],
        'ABN >2 - EOT 15' => ['Motor Vehicle', '', 4, 4, 'Renter - Agent', 500, 'Full Time', 2013, 'ABN > 2 - EOT 15'],
        'ABN >2years - EOT 25' => ['', '', 4, 4, '', 0, '', 2004, 'ABN > 2 years - EOT 25'],
        'ABN >2years - EOT 25' => ['', '', 4, 4, '', '', '', 2005, 'ABN > 2 years - EOT 25'],
    ]);

    it('correctly identifies rate column based on end of term age', function (
        int $vehicleYear,
        string $expected,
    ) {
        test()->travelTo('2025-05-07');

        $angle = new Calculations(Input::fromArray([
            'asset_type' => 'Motor Vehicle',
            'sub_asset_type' => '',
            'abn_registered_term' => 4,
            'gst_registered_term' => 4,
            'residential_status' => 'Renter - Agent',
            'credit_score_range' => 500,
            'employment_type' => 'Full Time',
            'vehicle_year' => $vehicleYear,
        ]));

        expect($angle->getRateColumn()->value)->toBe($expected);
    })->with([
        'EOT 10' => [2025, 'ABN > 2 - EOT 10'],
        'EOT 15' => [2013, 'ABN > 2 - EOT 15'],
        'EOT 20' => [2010, 'ABN > 2 - EOT 20'],
        'EOT 25' => [2004, 'ABN > 2 years - EOT 25'],
    ]);

    it('correctly determines A+ eligibility', function (
        ?int $abnTerm,
        ?int $gstTerm,
        ?int $creditScore,
        ?int $vehicleYear,
        ?string $assetType,
        bool $expected,
    ) {
        test()->travelTo('2025-08-21');
        $angle = new Calculations(Input::fromArray([
            'asset_type' => $assetType,
            'abn_registered_term' => $abnTerm,
            'gst_registered_term' => $gstTerm,
            'credit_score_range' => $creditScore,
            'vehicle_year' => $vehicleYear,
        ]));

        expect($angle->isAPlusEligible())->toBe($expected);
    })->with([
        'Eligible case' => [4, 2, 650, 2025, 'Motor Vehicle', true],
        'Non eligible case' => [2, 2, 650, 2000, 'Motor Vehicle', false],
        'Negative inputs' => [-4, -2, -650, 2025, 'Motor Vehicle', false],
        'Extremely large inputs' => [4, 2, 999999999999, 2025, 'Motor Vehicle', true],
        'Empty inputs' => [0, 0, 0, 0, 'Motor Vehicle', false],
        'Missing fields' => [4, null, null, 2025, 'Motor Vehicle', false],
    ]);

    it('correctly determines A++ eligibility', function (
        ?int $abnTerm,
        ?int $gstTerm,
        ?int $creditScore,
        ?int $vehicleYear,
        ?string $assetType,
        bool $expected,
    ) {
        test()->travelTo('2025-08-21');
        $angle = new Calculations(Input::fromArray([
            'asset_type' => $assetType,
            'abn_registered_term' => $abnTerm,
            'gst_registered_term' => $gstTerm,
            'credit_score_range' => $creditScore,
            'vehicle_year' => $vehicleYear,
        ]));

        expect($angle->isAPlusDoubleEligible())->toBe($expected);
    })->with([
        'Eligible case' => [8, 4, 650, 2025, 'Motor Vehicle', true],
        'Non eligible case' => [4, 4, 650, 2000, 'Motor Vehicle', false],
        'Negative inputs' => [-8, -4, -650, 2025, 'Motor Vehicle', false],
        'Extremely large inputs' => [8, 4, 999999999999, 2025, 'Motor Vehicle', true],
        'Empty inputs' => [0, 0, 0, 0, 'Motor Vehicle', false],
        'Missing fields' => [null, null, null, 2025, 'Motor Vehicle', false],
    ]);

    it('correctly identifies asset category', function (
        ?string $assetType,
        ?string $subAssetType,
        bool $propertyOwner,
        ?string $expected,
    ) {
        $angle = new Calculations(Input::fromArray([
            'asset_type' => $assetType,
            'sub_asset_type' => $subAssetType,
            'property_owner' => $propertyOwner,
        ]));

        expect($angle->getAssetCategory()?->value)->toBe($expected);
    })->with([
        'Property owner with primary asset' => ['Motor Vehicle', '', true, 'MV & Primary (Property Owner)'],
        'Property owner with secondary asset' => ['Other Equipment', 'Medical Equipment', true, 'Secondary (Property Owner)'],
        'Property owner with tertiary asset' => ['Other Equipment', 'Solar Equipment', true, 'Tertiary (Property Owner)'],
        'Non property owner with asset' => ['Leisure Goods', 'Jetski', true, null],
        'Empty inputs' => ['', '', false, null],
        'Missing fields' => ['Motor Vehicle', null, true, 'MV & Primary (Property Owner)'],
    ]);

    it('correctly calculates the max lend for asset', function (
        ?string $assetType,
        ?string $subAssetType,
        ?string $businessIncomeVerification,
        float $expected,
    ) {
        $angle = new Calculations(Input::fromArray([
            'asset_type' => $assetType,
            'sub_asset_type' => $subAssetType,
            'business_income_verification_method' => $businessIncomeVerification,
            'property_owner' => 'Yes',
        ]));

        expect($angle->getMaxLend())->toBe($expected);
    })->with([
        'Self Declaration - Motor Vehicle' => ['Motor Vehicle', '', 'Self Declaration', 200_000],
        'Self Declaration - Solar Equipment' => ['Other Equipment', 'Solar Equipment', 'Self Declaration', 50_000],
        'Self Declaration - Leisure Goods' => ['Leisure Goods', 'Caravan', 'Self Declaration', 250_000],
        'Lite Documentation - Motor Vehicle' => ['Motor Vehicle', '', 'Lite Documentation', 250_000],
        'Lite Documentation - Leisure Goods' => ['Leisure Goods', 'Caravan', 'Lite Documentation', 500_000],
        'Invalid equities' => ['Motor Vehicle', '', 'Full Documentation', 2_000_000],
        'Empty inputs' => [null, null, null, 2_000_000],
        'Missing fields' => ['Motor Vehicle', null, 'Full Documentation', 2_000_000],
    ]);

    it('correctly calculates the max lend for credit score', function (
        ?int $creditScoreRange,
        float $expected,
    ) {
        $angle = new Calculations(Input::fromArray([
            'asset_type' => 'Motor Vehicle',
            'credit_score_range' => $creditScoreRange,
            'property_owner' => 'Yes',
        ]));

        expect($angle->getMaxLend())->toBe($expected);
    })->with([
        'Credit score over 650' => [650, 2_000_000],
        'Credit score over 550' => [600, 250_000],
        'Credit score under 550' => [400, 2_000_000],
        'Zero input values' => [0, 2_000_000],
        'Negative input values' => [-700, 2_000_000],
        'Extremely large input values' => [999_999_999, 2_000_000],
        'Missing fields' => [null, 2_000_000],
    ]);

    it('correctly calculates the max lend for property ownership', function (
        ?string $propertyOwner,
        ?string $businessIncomeVerification,
        float $expected,
    ) {
        $angle = new Calculations(Input::fromArray([
            'business_income_verification_method' => $businessIncomeVerification,
            'property_owner' => $propertyOwner,
        ]));

        expect($angle->getMaxLend())->toBe($expected);
    })->with([
        'Self Declaration - Property owner' => ['Yes', 'Self Declaration', 250_000],
        'Self Declaration - Non property owner' => ['No', 'Self Declaration', 100_000],
        'Invalid equities' => ['', 'Full Documentation', 2_000_000],
        'Empty inputs' => [null, null, 2_000_000],
        'Missing fields' => [null, 'Self Declaration', 100_000],
    ]);
});

describe(KnockOuts::class, function () {
    it('correctly assesses max asset price or naf', function (?float $amountRequired, string $expected) {
        $calc = new Calculations($input = Input::fromArray([
            'business_income_verification_method' => 'Self Declaration',
            'property_owner' => 'No',
            'amount_required' => $amountRequired,
        ]));
        $knockouts = new KnockOuts($input, $calc);
        $knockouts->assessMaxAssetPriceOrNaf();

        expect($knockouts->summary())->{'maxAssetPriceOrNaf'}->toBe($expected);
    })->with([
        'Valid input' => [90_000, 'Pass'],
        'Invalid input' => [120_000, 'Fail'],
        'Zero input values' => [0, 'Pass'],
        'Negative input values' => [-90_000, 'Pass'],
        'Extremely large input values' => [999_999_999, 'Fail'],
        'Missing fields' => [null, 'Pass'],
    ]);

    it('correctly assesses motor vehicle cost', function (?float $vehiclePurchasePrice, string $expected) {
        $calc = new Calculations($input = Input::fromArray([
            'asset_type' => 'Motor Vehicle',
            'vehicle_purchase_price' => $vehiclePurchasePrice,
        ]));
        $knockouts = new KnockOuts($input, $calc);
        $knockouts->assessMotorVehicleCost();

        expect($knockouts->summary())->{'assessMotorVehicleCost'}->toBe($expected);
    })->with([
        'Valid input' => [190_000, 'Pass'],
        'Invalid input' => [300_000, 'Fail'],
        'Zero input values' => [0, 'Pass'],
        'Negative input values' => [-300_000, 'Pass'],
        'Extremely large input values' => [999_999_999, 'Fail'],
        'Missing fields' => [null, 'Pass'],
    ]);

    it('correctly assesses income verification', function (
        ?string $businessIncomeVerification,
        ?string $propertyOwner,
        ?int $abnRegisteredTerm,
        ?int $gstRegisteredTerm,
        ?float $amountRequired,
        string $expected,
    ) {
        $calc = new Calculations($input = Input::fromArray([
            'business_income_verification_method' => $businessIncomeVerification,
            'amount_required' => $amountRequired,
            'property_owner' => $propertyOwner,
            'abn_registered_term' => $abnRegisteredTerm,
            'gst_registered_term' => $gstRegisteredTerm,
        ]));
        $knockouts = new KnockOuts($input, $calc);
        $knockouts->assessIncomeVerification();

        expect($knockouts->summary())->{'assessIncomeVerification'}->toBe($expected);
    })->with([
        'Full Documentation' => ['Full Documentation', 'Yes', 3, 1, 35_000, 'Pass'],
        'Lite Documentation' => ['Lite Documentation', 'Yes', 2, 1, 35_000, 'Pass'],
        'Self Declaration' => ['Self Declaration', 'Yes', 3, 1, 35_000, 'Pass'],
        'Invalid input' => ['Self Declaration', 'No', 1, 1, 35_000, 'Fail'],
        'Zero input values' => ['Full Documentation', 'Yes', 0, 0, 0, 'Fail'],
        'Negative input values' => ['Lite Documentation', 'Yes', -2, -1, -35_000, 'Fail'],
        'Extremely large input values' => ['Self Declaration', 'Yes', 2, 1, 999_999_999, 'Fail'],
        'Missing fields' => ['Full Documentation', null, 3, null, 35_000, 'Pass'],
    ]);

    it('correctly assesses start up rules', function (
        ?string $businessIncomeVerification,
        ?int $creditScore,
        ?int $abnRegisteredTerm,
        ?float $deposit,
        ?float $amountRequired,
        ?float $vehiclePurchasePrice,
        string $expected,
    ) {
        $calc = new Calculations($input = Input::fromArray([
            'business_income_verification_method' => $businessIncomeVerification,
            'amount_required' => $amountRequired,
            'credit_score_range' => $creditScore,
            'deposit' => $deposit,
            'abn_registered_term' => $abnRegisteredTerm,
            'vehicle_purchase_price' => $vehiclePurchasePrice,
        ]));
        $knockouts = new KnockOuts($input, $calc);
        $knockouts->assessStartUpRules();

        expect($knockouts->summary())->{'assessStartUpRules'}->toBe($expected);
    })->with([
        'More than 2 years ABN' => ['Full Documentation', 900, 3, 10_000, 35_000, 35_000, 'Pass'],
        'Less than 2 years ABN' => ['Full Documentation', 900, 1, 10_000, 35_000, 35_000, 'Pass'],
        'Invalid input' => ['Self Declaration', 900, 1, 10_000, 35_000, 35_000, 'Fail'],
        'Zero input values' => ['Full Documentation', 0, 0, 0, 0, 0, 'Fail'],
        'Negative input values' => ['Full Documentation', -900, -1, -10_000, -35_000, -35_000, 'Fail'],
        'Extremely large input values' => ['Full Documentation', 990, 1, 10_000, 999_999_999, 999_999_999, 'Fail'],
        'Missing fields' => ['Full Documentation', null, 3, null, 35_000, 35_000, 'Pass'],
    ]);

    it('correctly assesses prime mover', function (
        ?string $subAssetType,
        ?int $abnRegisteredTerm,
        ?int $gstRegisteredTerm,
        ?string $propertyOwner,
        ?string $businessIncomeVerification,
        ?int $vehicleYear,
        string $expected,
    ) {
        test()->travelTo('2025-05-06');
        $calc = new Calculations($input = Input::fromArray([
            'asset_type' => 'Heavy Vehicle',
            'sub_asset_type' => $subAssetType,
            'abn_registered_term' => $abnRegisteredTerm,
            'gst_registered_term' => $gstRegisteredTerm,
            'property_owner' => $propertyOwner,
            'business_income_verification_method' => $businessIncomeVerification,
            'vehicle_year' => $vehicleYear,
            'term_requested' => 60,
        ]));
        $knockouts = new KnockOuts($input, $calc);
        $knockouts->assessPrimeMover();

        expect($knockouts->summary())->{'assessPrimeMover'}->toBe($expected);
    })->with([
        'Prime mover eligible' => ['Prime Mover', 5, 5, 'Yes', 'Full Documentation', 2010, 'Pass'],
        'Prime mover insufficient ABN' => ['Prime Mover', 4, 5, 'Yes', 'Full Documentation', 2010, 'Fail'],
        'Prime mover insufficient GST' => ['Prime Mover', 5, 4, 'Yes', 'Full Documentation', 2010, 'Fail'],
        'Prime mover not property owner' => ['Prime Mover', 5, 5, 'No', 'Full Documentation', 2010, 'Fail'],
        'Prime mover self declaration' => ['Prime Mover', 5, 5, 'Yes', 'Self Declaration', 2010, 'Fail'],
        'Prime mover age EOT too high' => ['Prime Mover', 5, 5, 'Yes', 'Full Documentation', 2004, 'Fail'],
        'Non prime mover asset' => ['Motor Vehicle', 5, 5, 'Yes', 'Full Documentation', 2010, 'Pass'],
        'Missing fields' => [null, 5, 5, 'Yes', 'Full Documentation', 2010, 'Pass'],
        'Zero input values' => ['Prime Mover', 0, 0, 'Yes', 'Full Documentation', 2010, 'Fail'],
        'Negative input values' => ['Prime Mover', -5, -5, 'No', 'Self Declaration', 2010, 'Fail'],
    ]);

    it('correctly assesses tertiary age', function (
        ?string $assetType,
        ?string $subAssetType,
        ?string $propertyOwner,
        ?int $vehicleYear,
        string $expected,
    ) {
        test()->travelTo('2025-05-06');
        $calc = new Calculations($input = Input::fromArray([
            'asset_type' => $assetType,
            'sub_asset_type' => $subAssetType,
            'property_owner' => $propertyOwner,
            'vehicle_year' => $vehicleYear,
        ]));
        $knockouts = new KnockOuts($input, $calc);
        $knockouts->assessTertiaryAge();

        expect($knockouts->summary())->{'assessTertiaryAge'}->toBe($expected);
    })->with([
        'Tertiary property owner within age' => ['Other Equipment', 'Solar Equipment', 'Yes', 2020, 'Pass'],
        'Tertiary property owner exceeds age' => ['Other Equipment', 'Solar Equipment', 'Yes', 2019, 'Fail'],
        'Tertiary non property owner within age' => ['Other Equipment', 'Solar Equipment', 'No', 2020, 'Pass'],
        'Tertiary non property owner exceeds age' => ['Other Equipment', 'Solar Equipment', 'No', 2019, 'Fail'],
        'Non tertiary asset' => ['Motor Vehicle', '', 'Yes', 2019, 'Pass'],
        'Missing sub asset type' => ['Other Equipment', null, 'Yes', 2020, 'Pass'],
        'Zero input values' => ['Other Equipment', 'Solar Equipment', 'Yes', 0, 'Pass'],
        'Negative input values' => ['Other Equipment', 'Solar Equipment', 'Yes', -100, 'Fail'],
    ]);
});
