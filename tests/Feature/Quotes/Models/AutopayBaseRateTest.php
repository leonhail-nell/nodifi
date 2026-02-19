<?php

declare(strict_types=1);

use App\Quotes\Enums\BrokerType;
use App\Quotes\Institutions\Autopay\Enums\CreditScoreRange;
use App\Quotes\Models\Rates\AutopayBaseRate;
use Tests\QuoteTestCase;

uses(
    QuoteTestCase::class,
)->group('Quotes');

beforeEach(function () {
    AutopayBaseRate::query()->delete();
});

describe(AutopayBaseRate::class, function () {
    it('fetches has property base rates', function () {
        $hasProperty = AutopayBaseRate::create([
            'has_property' => true,
            'broker_type' => null,
            'credit_score' => CreditScoreRange::Excellent,
            'age' => 'New',
            'lvr' => '<=90%',
            'rate' => 7.35,
        ]);

        AutopayBaseRate::insert([
            [
                'has_property' => false,
                'broker_type' => BrokerType::AssetBroker,
                'credit_score' => CreditScoreRange::VeryGood,
                'age' => 'New',
                'lvr' => '>110%-130%',
                'rate' => 1.23,
            ],
            [
                'has_property' => false,
                'broker_type' => BrokerType::AssetBroker,
                'credit_score' => CreditScoreRange::Good,
                'age' => 'New',
                'lvr' => '>90%-110%',
                'rate' => 4.56,
            ],
            [
                'has_property' => false,
                'broker_type' => BrokerType::AssetBroker,
                'credit_score' => CreditScoreRange::Poor,
                'age' => 'New',
                'lvr' => '<=90%',
                'rate' => 7.89,
            ],
        ]);

        $baseRates = AutopayBaseRate::hasProperty(true)->get();
        expect($baseRates)->tohaveCount(1);
        expect($baseRates->first())
            ->id->toBe($hasProperty->id)
            ->rate->toBe(7.35);
    });

    it('fetches non property owner base rates', function () {
        $nonPropertyOwner = AutopayBaseRate::create([
            'has_property' => false,
            'broker_type' => BrokerType::AssetBroker,
            'credit_score' => CreditScoreRange::Excellent,
            'age' => 'New',
            'lvr' => '<=90%',
            'rate' => 7.35,
        ]);

        AutopayBaseRate::insert([
            [
                'has_property' => true,
                'broker_type' => null,
                'credit_score' => CreditScoreRange::VeryGood,
                'age' => 'New',
                'lvr' => '>110%-130%',
                'rate' => 1.23,
            ],
            [
                'has_property' => true,
                'broker_type' => null,
                'credit_score' => CreditScoreRange::Good,
                'age' => 'New',
                'lvr' => '>90%-110%',
                'rate' => 4.56,
            ],
            [
                'has_property' => true,
                'broker_type' => null,
                'credit_score' => CreditScoreRange::Poor,
                'age' => 'New',
                'lvr' => '<=90%',
                'rate' => 7.89,
            ],
        ]);

        $baseRates = AutopayBaseRate::hasProperty(false)->get();
        expect($baseRates)->tohaveCount(1);
        expect($baseRates->first())
            ->id->toBe($nonPropertyOwner->id)
            ->rate->toBe(7.35);
    });

    it('fetches asset broker base rates', function () {
        $assetBroker = AutopayBaseRate::create([
            'has_property' => true,
            'broker_type' => BrokerType::AssetBroker,
            'credit_score' => CreditScoreRange::Excellent,
            'age' => 'New',
            'lvr' => '<=90%',
            'rate' => 7.35,
        ]);

        AutopayBaseRate::insert([
            [
                'has_property' => true,
                'broker_type' => BrokerType::MortgageBroker,
                'credit_score' => CreditScoreRange::VeryGood,
                'age' => 'New',
                'lvr' => '>110%-130%',
                'rate' => 1.23,
            ],
            [
                'has_property' => true,
                'broker_type' => null,
                'credit_score' => CreditScoreRange::Good,
                'age' => 'New',
                'lvr' => '>90%-110%',
                'rate' => 4.56,
            ],
        ]);

        $baseRates = AutopayBaseRate::assetBroker()->get();
        expect($baseRates)->tohaveCount(1);
        expect($baseRates->first())
            ->id->toBe($assetBroker->id)
            ->rate->toBe(7.35);
    });

    it('fetches mortgage broker base rates', function () {
        $mortagageBrokers = AutopayBaseRate::create([
            'has_property' => true,
            'broker_type' => BrokerType::MortgageBroker,
            'credit_score' => CreditScoreRange::Excellent,
            'age' => 'New',
            'lvr' => '<=90%',
            'rate' => 7.35,
        ]);

        AutopayBaseRate::insert([
            [
                'has_property' => true,
                'broker_type' => BrokerType::AssetBroker,
                'credit_score' => CreditScoreRange::VeryGood,
                'age' => 'New',
                'lvr' => '>110%-130%',
                'rate' => 1.23,
            ],
            [
                'has_property' => true,
                'broker_type' => null,
                'credit_score' => CreditScoreRange::Good,
                'age' => 'New',
                'lvr' => '>90%-110%',
                'rate' => 4.56,
            ],
        ]);

        $baseRates = AutopayBaseRate::mortgageBroker()->get();
        expect($baseRates)->tohaveCount(1);
        expect($baseRates->first())
            ->id->toBe($mortagageBrokers->id)
            ->rate->toBe(7.35);
    });
});
