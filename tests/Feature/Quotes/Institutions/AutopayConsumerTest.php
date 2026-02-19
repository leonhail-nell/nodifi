<?php

declare(strict_types=1);

use App\Quotes\Data\Input;
use App\Quotes\Enums\BrokerType;
use App\Quotes\Institutions\Autopay\Enums\CreditScoreRange;
use App\Quotes\Institutions\AutopayConsumer\Calculations;
use App\Quotes\Institutions\AutopayConsumer\KnockOuts;
use App\Quotes\Models\Rates\AutopayBaseRate;
use Tests\Concerns\HasPayloads;
use Tests\QuoteTestCase;

uses(
    QuoteTestCase::class,
    HasPayloads::class,
)->group('Quotes', 'Autopay-Consumer');

describe(Calculations::class, function () {
    it('correctly includes a casual employment in the rate loadings', function (
        string $employmentType,
        float $expected,
    ) {
        $autopay = new Calculations(Input::fromArray([
            'employment_type' => $employmentType,
        ]));

        expect($autopay->rateLoadings())->toBe($expected);
    })->with([
        'Non Casual' => ['Full-Time', 1.5],
        'Casual' => ['Casual', 2.5],
        'No inputs' => ['', 1.5],
    ]);

    it('gets the correct discount for an asset broker', function (
        ?string $assetBroker,
        ?float $discount,
        float $expected,
    ) {
        $autopay = new Calculations(Input::fromArray([
            'asset_broker' => $assetBroker,
            'customer_discount_rate' => $discount,
        ]));
        expect($autopay->getDiscount())->toBe($expected);
    })->with([
        'An asset broker with 3 customer discount' => ['Yes', 3, 2.0],
        'Negative numbers' => ['Yes', -3, 0.0],
        'Non asset broker' => ['No', 3.0, 0.0],
        'Zero inputs' => ['', 0.0, 0.0],
        'Null inputs' => [null, null, 0.0],
    ]);

    it('will calculate the maximum rate and rate loadings for an asset broker', function () {
        AutopayBaseRate::query()->delete();
        AutopayBaseRate::create([
            'has_property' => true,
            'broker_type' => BrokerType::AssetBroker,
            'credit_score' => CreditScoreRange::VeryGood,
            'age' => '10+',
            'lvr' => '>90%-110%',
            'rate' => 1.23,
        ]);

        $autopay = new Calculations(Input::fromArray([
            'asset_broker' => 'Yes',
        ]));

        expect($autopay->getMaxRate())->toBe(3.5);
    });

    it('will calculate the maximum rate for an asset broker', function () {
        AutopayBaseRate::query()->delete();
        AutopayBaseRate::create([
            'has_property' => true,
            'broker_type' => BrokerType::AssetBroker,
            'credit_score' => CreditScoreRange::VeryGood,
            'age' => '10+',
            'lvr' => '>90%-110%',
            'rate' => 1.23,
        ]);

        $autopay = new Calculations(Input::fromArray([
            'asset_broker' => 'Yes',
        ]));

        expect($autopay->getBaseRate())->toBe(1.5);
    });

    it('gets the correct rate for a non-asset broker', function () {
        AutopayBaseRate::query()->delete();
        AutopayBaseRate::create([
            'has_property' => true,
            'broker_type' => BrokerType::MortgageBroker,
            'credit_score' => CreditScoreRange::VeryGood,
            'age' => '10+',
            'lvr' => '>90%-110%',
            'rate' => 1.23,
        ]);

        $autopay = new Calculations(Input::fromArray([
            'asset_broker' => 'No',
        ]));

        expect($autopay->getMaxRate())->toBe(1.5);
        expect($autopay->getBaseRate())->toBe(1.5);
    });

    it('correctly gets the max lend for credit score', function (
        ?int $creditScore,
        float $expected,
    ) {
        $autopay = new Calculations(Input::fromArray([
            'client_age' => 35,
            'credit_score_range' => $creditScore,
            'vehicle_year' => 2025,
            'property_owner' => 'Yes',
        ]));

        expect($autopay->getMaxLend())->toBe($expected);
    })->with([
        'A credit score with more than 650' => [700, 150_000],
        'Negative numbers' => [-600, 50_000],
        'Zero inputs' => [0, 150_000],
        'Null inputs' => [null, 150_000],
        'A credit score with less than 550' => [549, 50_000],
    ]);

    it('correctly gets the max lend for casuals', function (
        ?string $employmentType,
        ?string $propertyOwner,
        float $expected,
    ) {
        $autopay = new Calculations(Input::fromArray([
            'client_age' => 35,
            'employment_type' => $employmentType,
            'property_owner' => $propertyOwner,
            'vehicle_year' => 2025,
            'credit_score_range' => '900',
        ]));

        expect($autopay->getMaxLendBeforeAdjustment())->toBe($expected);
    })->with([
        'A Casual employment with property' => ['Casual', 'Yes', 100_000],
        'A Casual employment but non property owner' => ['Casual', 'No', 50_000],
        'A non casual employment' => ['Full-Time', 'Yes', 150_000],
        'Null inputs' => [null, null, 100_000],
    ]);

    it('correctly includes a vendor type in the rate loadings', function (
        string $vendorType,
        float $expected,
    ) {
        $autopay = new Calculations(Input::fromArray([
            'vendor_type' => $vendorType,
        ]));

        expect($autopay->rateLoadings())->toBe($expected);
    })->with([
        'Private Sale' => ['Private Sale', 2.0],
        'Dealer' => ['Dealer', 1.5],
        'No inputs' => ['', 1.5],
    ]);
});

describe(KnockOuts::class, function () {
    it('correctly assesses sale type', function (string $saleType, float $amountRequired, string $expected) {
        $calc = new Calculations($input = Input::fromArray([
            'amount_required' => $amountRequired,
            'vendor_type' => $saleType,
            'vehicle_year' => 2025,
            'retail_value' => 0,
        ]));
        $knockouts = new KnockOuts($input, $calc);
        $knockouts->assessSaleType();

        expect($knockouts->summary())->{'saleType'}->toBe($expected);
    })->with([
        'Dealer' => ['Dealer', 75_000, 'Pass'],
        'Refinance' => ['Refinance', 75_000, 'Pass'],
        'Valid Private Sale' => ['Private Sale', 75_000, 'Pass'],
        'Invalid Private Sale' => ['Private Sale', 95_000, 'Fail'],
        'No input' => ['', 0, 'Pass'],
    ]);

    it('correctly assesses credit score', function (
        ?string $employmentType,
        int $creditScore,
        string $expected,
    ) {
        $calc = new Calculations($input = Input::fromArray([
            'employment_type' => $employmentType,
            'credit_score_range' => $creditScore,
        ]));
        $knockouts = new KnockOuts($input, $calc);
        $knockouts->assessCreditScore($creditScore, $employmentType);

        expect($knockouts->summary())->{'creditScore'}->toBe($expected);
    })->with([
        'Casual with minimum 550 credit score' => ['Casual', 550, 'Pass'],
        'Non casual with minimum 400 credit score' => ['Full-Time', 400, 'Pass'],
        'Casual with less than 550' => ['Casual', 500, 'Fail'],
        'Non casual with less than 400 credit score' => ['Full-Time', 390, 'Fail'],
        'No input' => ['', 0, 'Pass'],
    ]);

    it('correctly assesses employment', function (
        ?string $employmentType,
        int $termCurrentEmployment,
        string $expected,
    ) {
        $calc = new Calculations($input = Input::fromArray([
            'employment_type' => $employmentType,
            'term_current_employment' => $termCurrentEmployment,
        ]));
        $knockouts = new KnockOuts($input, $calc);
        $knockouts->assessEmployment($termCurrentEmployment, $employmentType);

        expect($knockouts->summary())->{'employment'}->toBe($expected);
    })->with([
        'Full time with 3 years employment' => ['Full-Time', 3, 'Pass'],
        'Part time with 6 years employment' => ['Part-Time', 6, 'Pass'],
        'Casual with 12 years employment' => ['Casual', 12, 'Pass'],
        'Full time with 1 year employment' => ['Full-Time', 1, 'Fail'],
        'No input' => ['', 0, 'Pass'],
    ]);
});
