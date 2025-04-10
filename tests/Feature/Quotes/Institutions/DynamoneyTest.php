<?php

declare(strict_types=1);

use App\Quotes\Data\Input;
use App\Quotes\Institutions\Dynamoney;
use App\Quotes\Institutions\Dynamoney\Calculations;
use App\Quotes\Institutions\Dynamoney\KnockOuts;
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
        ])->toArray(), [
            'ppsr' => 0,
            'chattel_mortgage' => 0,
            'private_sale_lease_back_chattel_mortgage' => 0,
            'monthly_account_fee' => 0,
            'maximum_broker_fee' => 0,
            'minimum_broker_fee' => 0,
            'payment_terms' => 0,
            'max_balloon_pecentage' => 0,
            'vehicle_age' => 0,
            'rate_loadings' => [
                'Director Score < 500' => 0,
                'Private Sale' => 0,
                'Non-property owner' => 1.25,
                'ABN/GST age < 24 months' => 0,
                'Paid adverse' => 0,
            ],
        ]);
        expect($dynamoney->getRateLoadings())->toBe($expected);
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
        ])->toArray(), [
            'ppsr' => 0,
            'chattel_mortgage' => 0,
            'private_sale_lease_back_chattel_mortgage' => 0,
            'monthly_account_fee' => 0,
            'maximum_broker_fee' => 0,
            'minimum_broker_fee' => 0,
            'payment_terms' => 0,
            'max_balloon_pecentage' => 0,
            'vehicle_age' => 0,
            'rate_loadings' => [
                'Director Score < 500' => 0,
                'Private Sale' => 0,
                'Non-property owner' => 0,
                'ABN/GST age < 24 months' => 0,
                'Paid adverse' => 0,
            ],
        ]);
        expect($dynamoney->getRateChartSelection())->toBe($expected);
    })->with([
        'Tier 1' => ['Motor Vehicle', '', 5],
        'Tier 2' => ['Heavy Vehicles', 'Camper Trailer', 1],
        'Tier 3' => ['Other Equipment', 'Solar Equipment', 2],
        'Tier 4' => ['Other Equipment', 'Computer Hardware', 3],
        'No inputs' => ['', '', 0],
    ]);
});
