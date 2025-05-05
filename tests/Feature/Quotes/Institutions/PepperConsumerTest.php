<?php

declare(strict_types=1);

use App\Quotes\Actions\RunQuote;
use App\Quotes\Data\Input;
use App\Quotes\Institutions\PepperConsumer;
use App\Quotes\Models\Rates\PepperConsumerBaseRate;
use Tests\Concerns\HasPayloads;
use Tests\QuoteTestCase;

uses(
    QuoteTestCase::class,
    HasPayloads::class
)->group('Quotes');

beforeEach(function () {
    test()->travelTo('2025-03-14');
});

describe(PepperConsumer::class, function () {
    it('correctly matches rates', function () {
        PepperConsumerBaseRate::truncate();
        PepperConsumerBaseRate::create([
            'category' => 'Motor Vehicles',
            'tier' => 'C',
            'age' => 'New',
            'rate' => 15.19,
        ]);

        $output = app(RunQuote::class)($this->fixture('quotes/payloads/pepper-consumer-test-rate-20250325'));

        expect($output)
            ->lenders->toHaveKey('nod-asset-pepper-consumer')
            ->lenders->{'nod-asset-pepper-consumer'}->{'actual-payment'}->{'base-rate'}->toBe(13.19);
    });

    it('correctly matches rates for Bid Brokers', function () {
        PepperConsumerBaseRate::truncate();
        PepperConsumerBaseRate::create([
            'category' => 'Motor Vehicles (BID Broker)',
            'tier' => 'C',
            'age' => 'New',
            'rate' => 14.19,
        ]);

        $output = app(RunQuote::class)($this->fixture('quotes/payloads/pepper-consumer-bid-broker-20250314'));

        expect($output)
            ->lenders->toHaveKey('nod-asset-pepper-consumer')
            ->lenders->{'nod-asset-pepper-consumer'}->{'actual-payment'}->{'base-rate'}->toBe(14.19);
    });

    it('correctly identifies asset broker', function (string $assetBroker, bool $expected) {
        $pepperConsumer = new PepperConsumer(Input::fromArray([
            'asset_broker' => $assetBroker,
        ])->toArray());

        expect($pepperConsumer->isAssetBroker())->toBe($expected);
    })->with([
        'Asset broker' => ['Yes', true],
        'Not asset broker' => ['No', false],
        'Unspecified' => ['', false],
    ]);

    it('correctly identifies bid broker category', function (string $assetType, ?string $subAssetType, string $category) {
        $pepperConsumer = new PepperConsumer(Input::fromArray([
            'asset_type' => $assetType,
            'sub_asset_type' => $subAssetType,
        ])->toArray());

        expect($pepperConsumer->getBidBrokerCategory())->toBe($category);
    })->with([
        'Motor Vehicles (BID Broker)' => ['Motor Vehicle', null, 'Motor Vehicles (BID Broker)'],
        'Caravans (BID Broker)' => ['Leisure Goods', 'Caravan', 'Caravans (BID Broker)'],
        'Marine and Motorbikes (BID Broker)' => ['Leisure Goods', 'Jetski', 'Marine and Motorbikes (BID Broker)'],
        'Marine and Motorbikes (BID Broker)' => ['Leisure Goods', 'Trail Bike - Unregistered', 'Marine and Motorbikes (BID Broker)'],
    ]);

    it('correctly identifies asset category', function (string $assetType, ?string $subAssetType, int $category) {
        $pepperConsumer = new PepperConsumer(Input::fromArray([
            'asset_type' => $assetType,
            'sub_asset_type' => $subAssetType,
        ])->toArray());

        expect($pepperConsumer->getAssetCategory())->toBe($category);
    })->with([
        'Motor Vehicles 1' => ['Motor Vehicle', null, 1],
        'Marine and Motorbikes 2' => ['Leisure Goods', 'Motorbike - Road Registered', 2],
        'Caravans 3' => ['Leisure Goods', 'Caravan', 3],
        'Marine and Motorbikes 4' => ['Leisure Goods', 'Jetski', 4],
        'Marine and Motorbikes 5' => ['Leisure Goods', 'Trail Bike - Unregistered', 5],
    ]);

    it('correctly identifies overs rate', function (array $input, float $expected) {
        $pepperConsumer = new PepperConsumer(Input::fromArray($input)->toArray());

        expect($pepperConsumer)->getOversRate()->toBe($expected);
    })->with([
        'Asset broker - Property owner - Full Time - No Infringements' => [
            [
                'asset_broker' => 'Yes',
                'property_owner' => 'Yes',
                'employment_type' => 'Full Time',
                'credit_history' => 'No Infringements',
            ],
            PepperConsumer::OVERS_RATES['A'],
        ],
        'Asset broker - Mortgage - Casual - No Infringements' => [
            [
                'asset_broker' => 'Yes',
                'residential_status' => 'Mortgage',
                'employment_type' => 'Casual',
                'credit_history' => 'No Infringements',
            ],
            PepperConsumer::OVERS_RATES['B'],
        ],
        'Asset broker - Boarder - Casual - No Infringements' => [
            [
                'asset_broker' => 'Yes',
                'residential_status' => 'Boarder',
                'employment_type' => 'Casual',
                'credit_history' => 'No Infringements',
            ],
            PepperConsumer::OVERS_RATES['C'],
        ],
        'Asset broker - Renter - Part Time - Paid Infringements' => [
            [
                'asset_broker' => 'Yes',
                'residential_status' => 'Renter',
                'employment_type' => 'Part Time',
                'credit_history' => 'Paid Infringements',
            ],
            PepperConsumer::OVERS_RATES['C'],
        ],
        'Asset broker - Renter - Part Time - Unknown credit history' => [
            [
                'asset_broker' => 'Yes',
                'residential_status' => 'Renter',
                'employment_type' => 'Part Time',
                'credit_history' => '',
            ],
            PepperConsumer::OVERS_RATES['C'],
        ],
        'Non-asset broker - Boarder - Full Time - No Infringements' => [
            [
                'asset_broker' => 'No',
                'residential_status' => 'Boarder',
                'employment_type' => 'Full Time',
                'credit_history' => 'No Infringements',
            ],
            PepperConsumer::OVERS_RATES['Non Asset Broker'],
        ],
        'Non-asset broker - Property Owner - Full Time - No Infringements' => [
            [
                'asset_broker' => 'No',
                'residential_status' => 'Mortgage',
                'employment_type' => 'Full Time',
                'credit_history' => 'No Infringements',
            ],
            PepperConsumer::OVERS_RATES['Non Asset Broker'],
        ],
    ]);

    it('correctly identifies detailed residence', function (
        array $input,
        string $expectedResidenceDetailed,
        string $expectedResidential,
    ) {
        $pepperConsumer = new PepperConsumer(Input::fromArray($input)->toArray());

        expect($pepperConsumer->getRates())
            ->{'Residence Detailed'}->toBe($expectedResidenceDetailed)
            ->{'Residential'}->toBe($expectedResidential);
    })->with([
        'Residential status mortgage' => [
            [
                'residential_status' => 'Mortgage',
            ],
            'Mortgage',
            'A',
        ],
        'Residential status outright' => [
            [
                'residential_status' => 'Own Outright',
            ],
            'Mortgage',
            'A',
        ],
        'Property owner' => [
            [
                'property_owner' => 'Yes',
            ],
            'Mortgage',
            'A',
        ],
        'Renter - Private' => [
            [
                'residential_status' => 'Renter Private',
            ],
            'Renter',
            'B',
        ],
        'Renter - Agent' => [
            [
                'residential_status' => 'Renter Agent',
            ],
            'Renter',
            'B',
        ],
        'Boarder' => [
            [
                'residential_status' => 'Boarder',
            ],
            'Boarder',
            'C',
        ],
        'Unspecified' => [
            [
                'residential_status' => '',
            ],
            'Boarder',
            'C',
        ],
    ]);

    it('correctly identifies deposit percentage', function (
        int $deposit,
        int $vehiclePurchasePrice,
        float $expected,
    ) {
        $pepperConsumer = new PepperConsumer(Input::fromArray([
            'deposit' => $deposit,
            'vehicle_purchase_price' => $vehiclePurchasePrice,
        ])->toArray());

        expect($pepperConsumer)->getRates()->{'Deposit Percentage'}->toEqual($expected);
    })->with([
        'No deposit' => [0, 0, 0],
        'Deposit without purchase price' => [10_000, 0, 0],
        'Deposit with purchase price' => [10_000, 50_000, 0.2],
    ]);

    it('correctly identifies employment', function (
        string $employmentType,
        string $expected,
    ) {
        $pepperConsumer = new PepperConsumer(Input::fromArray([
            'employment_type' => $employmentType,
        ])->toArray());

        expect($pepperConsumer)->getRates()->{'Employment'}->toBe($expected);
    })->with([
        'Full Time' => ['Full Time', 'A'],
        'Part Time' => ['Part Time', 'B'],
        'Casual' => ['Casual', 'C'],
        'Self Employed - Sole Trader' => ['Self Employed - Sole Trader', 'A'],
        'Self Employed - Company' => ['Self Employed - Company', 'A'],
        'Unspecified' => ['', 'A'],
    ]);

    it('correctly identifies before infringement rating', function (
        string $employmentType,
        string $residentialStatus,
        int $expected,
    ) {
        $pepperConsumer = new PepperConsumer(Input::fromArray([
            'employment_type' => $employmentType,
            'residential_status' => $residentialStatus,
        ])->toArray());

        expect($pepperConsumer)->getRates()->{'Before Infringements'}->toBe($expected);
    })->with([
        'Casual - Mortgage' => ['Casual', 'Mortgage', 2],
        'Casual - Boarder' => ['Casual', 'Boarder', 1],
        'Full Time - Renter Private' => ['Full Time', 'Renter Private', 2],
        'Full Time - Renter Agent' => ['Full Time', 'Renter Agent', 2],
        'Full Time - Mortgage' => ['Full Time', 'Mortgage', 3],
        'Unspecified - Unspecified' => ['', '', 1],
    ]);

    it('correctly identifies infringements', function (
        string $creditHistory,
        int $expected,
    ) {
        $pepperConsumer = new PepperConsumer(Input::fromArray([
            'credit_history' => $creditHistory,
        ])->toArray());

        expect($pepperConsumer)->getRates()->{'Infringements'}->toBe($expected);
    })->with([
        'No Infringements' => ['No Infringements', 0],
        'Paid Infringements' => ['Paid Infringements', 1],
        'Unknown' => ['', 2],
    ]);

    it('correctly identifies infringement assessment', function (
        string $employmentType,
        string $residentialStatus,
        string $creditHistory,
        int $expected,
    ) {
        $pepperConsumer = new PepperConsumer(Input::fromArray([
            'employment_type' => $employmentType,
            'residential_status' => $residentialStatus,
            'credit_history' => $creditHistory,
        ])->toArray());

        expect($pepperConsumer)->getRates()
            ->{'Result (Before infringements - infringements)'}->toBe($expected);
    })->with([
        'Casual - Mortgage - No Infringements' => ['Casual', 'Mortgage', 'No Infringements', 2],
        'Casual - Boarder - No Infringements' => ['Casual', 'Boarder', 'No Infringements', 1],
        'Part Time - Renter Private - No Infringements' => ['Part', 'Renter Private', 'No Infringements', 2],
        'Full Time - Mortgage - No Infringements' => ['Full Time', 'Mortgage', 'No Infringements', 3],

        'Casual - Mortgage - Paid Infringements' => ['Casual', 'Mortgage', 'Paid Infringements', 1],
        'Casual - Boarder - Paid Infringements' => ['Casual', 'Boarder', 'Paid Infringements', 1],
        'Part Time - Renter Private - Paid Infringements' => ['Part Time', 'Renter Private', 'Paid Infringements', 1],
        'Full Time - Mortgage - Paid Infringements' => ['Full Time', 'Mortgage', 'Paid Infringements', 2],

        'Casual - Mortgage - Unknown Infringements' => ['Casual', 'Mortgage', '', 1],
        'Casual - Boarder - Unknown Infringements' => ['Casual', 'Boarder', '', 1],
        'Part Time - Renter Private - Unknown Infringements' => ['Part Time', 'Renter Private', '', 1],
        'Full Time - Mortgage - Unknown Infringements' => ['Full Time', 'Mortgage', '', 1],
    ]);

    it('correctly identifies risk grades', function (
        string $employmentType,
        string $residentialStatus,
        string $creditHistory,
        string $expectedRiskGrade,
        string $expectedMotorVehicleCaravanRiskGrade,
    ) {
        $pepperConsumer = new PepperConsumer(Input::fromArray([
            'employment_type' => $employmentType,
            'residential_status' => $residentialStatus,
            'credit_history' => $creditHistory,
        ])->toArray());

        expect($pepperConsumer->getRates())
            ->{'Motor Vehicle and Caravans Risk Grade'}->toBe($expectedMotorVehicleCaravanRiskGrade)
            ->{'Risk Grade'}->toBe($expectedRiskGrade);
    })->with([
        'Casual - Mortgage - No Infringements' => ['Casual', 'Mortgage', 'No Infringements', 'B', 'B'],
        'Casual - Boarder - No Infringements' => ['Casual', 'Boarder', 'No Infringements', 'C', 'C'],
        'Part Time - Renter Private - No Infringements' => ['Part', 'Renter Private', 'No Infringements', 'B', 'B'],
        'Full Time - Mortgage - No Infringements' => ['Full Time', 'Mortgage', 'No Infringements', 'A', 'A'],

        'Casual - Mortgage - Paid Infringements' => ['Casual', 'Mortgage', 'Paid Infringements', 'C', 'C'],
        'Casual - Boarder - Paid Infringements' => ['Casual', 'Boarder', 'Paid Infringements', 'C', 'C'],
        'Part Time - Renter Private - Paid Infringements' => ['Part Time', 'Renter Private', 'Paid Infringements', 'C', 'C'],
        'Full Time - Mortgage - Paid Infringements' => ['Full Time', 'Mortgage', 'Paid Infringements', 'B', 'B'],

        'Casual - Mortgage - Unknown Infringements' => ['Casual', 'Mortgage', '', 'C', 'C'],
        'Casual - Boarder - Unknown Infringements' => ['Casual', 'Boarder', '', 'C', 'C'],
        'Part Time - Renter Private - Unknown Infringements' => ['Part Time', 'Renter Private', '', 'C', 'C'],
        'Full Time - Mortgage - Unknown Infringements' => ['Full Time', 'Mortgage', '', 'C', 'C'],
    ]);

    it('correctly identifies motorhome risk grades', function () {
        $pepperConsumer = new PepperConsumer(Input::fromArray([
            'sub_asset_type' => 'Caravan',
            'employment_type' => 'Part Time',
            'residential_status' => 'Renter Private',
            'credit_history' => 'Paid Infringements',
        ])->toArray());

        expect($pepperConsumer->getRates())
            ->{'Motor Vehicle and Caravans Risk Grade'}->toBe('N/A')
            ->{'Risk Grade'}->toBe('C');
    });
});
