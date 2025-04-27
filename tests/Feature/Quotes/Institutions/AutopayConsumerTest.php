<?php

declare(strict_types=1);

use App\Quotes\Data\Input;
use App\Quotes\Enums\BrokerType;
use App\Quotes\Enums\LoanType;
use App\Quotes\Institutions\AutopayConsumer\Calculations;
use App\Quotes\Models\Rates\AutopayBaseRate;
use Tests\Concerns\HasPayloads;
use Tests\QuoteTestCase;

uses(
    QuoteTestCase::class,
    HasPayloads::class,
)->group('Quotes');

describe(Calculations::class, function () {
    it('correctly includes a non property owner in the rate loadings', function (
        string $propertyOwner,
        float $expected,
    ) {
        $autopay = new Calculations(Input::fromArray([
            'property_owner' => $propertyOwner,
        ])->toArray());

        expect($autopay->rateLoadings())->toBe($expected);
    })->with([
        'Non property owner' => ['No', 3.0],
        'A property owner' => ['Yes', 1.5],
        'No inputs' => ['', 3.0],
    ]);

    it('identifies an asset broker', function (
        string $assetBroker,
        bool $expected,
    ) {
        $autopay = new Calculations(Input::fromArray([
            'asset_broker' => $assetBroker,
        ])->toArray());
        expect($autopay->isAssetBroker())->toBe($expected);
    })->with([
        'An Asset Broker' => ['Yes', true],
        'Non Asset Broker' => ['No', false],
        'No inputs' => ['', false],
    ]);

    it('gets the correct discount for an asset broker', function (
        ?string $assetBroker,
        ?float $discount,
        float $expected,
    ) {
        $autopay = new Calculations(Input::fromArray([
            'asset_broker' => $assetBroker,
            'customer_discount_rate' => $discount,
        ])->toArray());
        expect($autopay->getDiscount())->toBe($expected);
    })->with([
        'An asset broker with 3 customer discount' => ['Yes', 3, 2.0],
        'Negative numbers' => ['Yes', -3, 0.0],
        'Non asset broker' => ['No', 3.0, 0.0],
        'Zero inputs' => ['', 0.0, 0.0],
        'Null inputs' => [null, null, 0.0],
    ]);

    it('will calculate the maximum rate and rate loadings for an asset broker', function () {
        AutopayBaseRate::truncate();
        AutopayBaseRate::create([
            'loan_type' => LoanType::Consumer,
            'broker_type' => BrokerType::AssetBroker,
            'credit_score' => '650-749',
            'age' => '10+',
            'lvr' => '>90%-110%',
            'rate' => 1.23,
        ]);

        $autopay = new Calculations(Input::fromArray([
            'asset_broker' => 'Yes',
        ])->toArray());

        expect($autopay->getMaxRate())->toBe(6.23);
    });

    it('will calculate the maximum rate for an asset broker', function () {
        AutopayBaseRate::truncate();
        AutopayBaseRate::create([
            'loan_type' => LoanType::Consumer,
            'broker_type' => BrokerType::AssetBroker,
            'credit_score' => '650-749',
            'age' => '10+',
            'lvr' => '>90%-110%',
            'rate' => 1.23,
        ]);

        $autopay = new Calculations(Input::fromArray([
            'asset_broker' => 'Yes',
        ])->toArray());

        expect($autopay->getBaseRate())->toBe(4.23);
    });

    it('gets the correct rate for a non-asset broker', function () {
        AutopayBaseRate::truncate();
        AutopayBaseRate::create([
            'loan_type' => LoanType::Consumer,
            'broker_type' => BrokerType::MortgageBroker,
            'credit_score' => '650-749',
            'age' => '10+',
            'lvr' => '>90%-110%',
            'rate' => 1.23,
        ]);

        $autopay = new Calculations(Input::fromArray([
            'asset_broker' => 'No',
        ])->toArray());

        expect($autopay->getMaxRate())->toBe(1.23);
        expect($autopay->getBaseRate())->toBe(1.23);
    });
});
