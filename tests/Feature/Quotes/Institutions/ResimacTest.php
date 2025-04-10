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

        ResimacBaseRate::truncate();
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

    it('correctly identifies a property owner with a prime mover asset', function (
        string $residentialStatus,
        string $propertyOwner,
        string $expected,
    ) {
        $resimac = new Calculations(Input::fromArray([
            'residential_status' => $residentialStatus,
            'property_owner' => $propertyOwner,
        ])->toArray(), [
            'consumer_fee' => 0,
            'ppsr' => 0,
            'monthly_account_fee' => 0,
            'minimum_broker_fee' => 0,
            'max_allowable_ltv' => 0,
            'private_sale_lease' => 0,
            'max_rate_loading' => 0,
        ]);

        expect($resimac->isPropertyOwner())->toBe($expected);
    })->with([
        'Explicit property owner' => ['', 'Yes', 'Yes'],
        'Explicit property non-owner' => ['', 'No', 'No'],
        'Implicit property owner with mortgage' => ['Mortgage', '', 'Yes'],
        'Implicit property owner with outright ownership' => ['Own Outright', '', 'Yes'],
        'No input' => ['', '', 'No'],
    ]);

    it('correctly assess prime mover property owner knockouts', function (
        string $assetType,
        string $subAssetType,
        string $propertyOwner,
        string $assessment,
    ) {
        $resimacKnockout = new KnockOuts(Input::fromArray([
            'asset_type' => $assetType,
            'sub_asset_type' => $subAssetType,
            'property_owner' => $propertyOwner,
        ])->toArray(), [
            'consumer_fee' => 0,
            'ppsr' => 0,
            'monthly_account_fee' => 0,
            'minimum_broker_fee' => 0,
            'max_allowable_ltv' => 0,
            'private_sale_lease' => 0,
            'max_rate_loading' => 0,
        ]);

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
        ])->toArray(), [
            'consumer_fee' => 0,
            'ppsr' => 0,
            'monthly_account_fee' => 0,
            'minimum_broker_fee' => 0,
            'max_allowable_ltv' => 0,
            'private_sale_lease' => 0,
            'max_rate_loading' => 0,
            'rate_loadings' => [
                'Private Sale' => 0.0,
                'Asset Age > 15yrs EOT' => 0.0,
                'Prime Mover' => 0.0,
                'Classic Cars' => 0.0,
            ],
            'rate_discounts' => [
                'EV Discount' => -0.1,
                'Premium Plus' => 0,
            ],
        ]);
        expect($resimac->getRateLoadings())->toBe($expected);
    })->with([
        'Full Electric' => ['Full Electric', -0.1],
        'Not Electric Vehicle' => ['No', 0.0],
        'Plug-in Hybrid' => ['Plug-in Hybrid', 0.0],
        'No inputs' => ['', 0.0],
    ]);
});
