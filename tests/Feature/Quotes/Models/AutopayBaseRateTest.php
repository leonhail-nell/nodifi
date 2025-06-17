<?php

declare(strict_types=1);

use App\Quotes\Enums\BrokerType;
use App\Quotes\Enums\LoanType;
use App\Quotes\Models\Rates\AutopayBaseRate;
use Tests\QuoteTestCase;

uses(
    QuoteTestCase::class,
)->group('Quotes');

beforeEach(function () {
    AutopayBaseRate::query()->delete();
});

describe(AutopayBaseRate::class, function () {
    it('fetches commercial base rates', function () {
        $commercial = AutopayBaseRate::create([
            'loan_type' => LoanType::Commercial,
            'broker_type' => null,
            'credit_score' => '850+',
            'age' => 'New',
            'lvr' => '<=90%',
            'rate' => 7.35,
        ]);

        AutopayBaseRate::insert([
            [
                'loan_type' => LoanType::Consumer,
                'broker_type' => BrokerType::AssetBroker,
                'credit_score' => '750-849',
                'age' => 'New',
                'lvr' => '>110%-130%',
                'rate' => 1.23,
            ],
            [
                'loan_type' => LoanType::Consumer,
                'broker_type' => BrokerType::AssetBroker,
                'credit_score' => '650-749',
                'age' => 'New',
                'lvr' => '>90%-110%',
                'rate' => 4.56,
            ],
            [
                'loan_type' => LoanType::Consumer,
                'broker_type' => BrokerType::AssetBroker,
                'credit_score' => '550-649',
                'age' => 'New',
                'lvr' => '<=90%',
                'rate' => 7.89,
            ],
        ]);

        $baseRates = AutopayBaseRate::commercial()->get();
        expect($baseRates)->tohaveCount(1);
        expect($baseRates->first())
            ->id->toBe($commercial->id)
            ->rate->toBe('7.35');
    });

    it('fetches consumer base rates', function () {
        $consumer = AutopayBaseRate::create([
            'loan_type' => LoanType::Consumer,
            'broker_type' => BrokerType::AssetBroker,
            'credit_score' => '850+',
            'age' => 'New',
            'lvr' => '<=90%',
            'rate' => 7.35,
        ]);

        AutopayBaseRate::insert([
            [
                'loan_type' => LoanType::Commercial,
                'broker_type' => null,
                'credit_score' => '750-849',
                'age' => 'New',
                'lvr' => '>110%-130%',
                'rate' => 1.23,
            ],
            [
                'loan_type' => LoanType::Commercial,
                'broker_type' => null,
                'credit_score' => '650-749',
                'age' => 'New',
                'lvr' => '>90%-110%',
                'rate' => 4.56,
            ],
            [
                'loan_type' => LoanType::Commercial,
                'broker_type' => null,
                'credit_score' => '550-649',
                'age' => 'New',
                'lvr' => '<=90%',
                'rate' => 7.89,
            ],
        ]);

        $baseRates = AutopayBaseRate::consumer()->get();
        expect($baseRates)->tohaveCount(1);
        expect($baseRates->first())
            ->id->toBe($consumer->id)
            ->rate->toBe('7.35');
    });

    it('fetches asset broker base rates', function () {
        $assetBroker = AutopayBaseRate::create([
            'loan_type' => LoanType::Consumer,
            'broker_type' => BrokerType::AssetBroker,
            'credit_score' => '850+',
            'age' => 'New',
            'lvr' => '<=90%',
            'rate' => 7.35,
        ]);

        AutopayBaseRate::insert([
            [
                'loan_type' => LoanType::Consumer,
                'broker_type' => BrokerType::MortgageBroker,
                'credit_score' => '750-849',
                'age' => 'New',
                'lvr' => '>110%-130%',
                'rate' => 1.23,
            ],
            [
                'loan_type' => LoanType::Commercial,
                'broker_type' => null,
                'credit_score' => '650-749',
                'age' => 'New',
                'lvr' => '>90%-110%',
                'rate' => 4.56,
            ],
        ]);

        $baseRates = AutopayBaseRate::assetBroker()->get();
        expect($baseRates)->tohaveCount(1);
        expect($baseRates->first())
            ->id->toBe($assetBroker->id)
            ->rate->toBe('7.35');
    });

    it('fetches mortgage broker base rates', function () {
        $mortagageBrokers = AutopayBaseRate::create([
            'loan_type' => LoanType::Consumer,
            'broker_type' => BrokerType::MortgageBroker,
            'credit_score' => '850+',
            'age' => 'New',
            'lvr' => '<=90%',
            'rate' => 7.35,
        ]);

        AutopayBaseRate::insert([
            [
                'loan_type' => LoanType::Consumer,
                'broker_type' => BrokerType::AssetBroker,
                'credit_score' => '750-849',
                'age' => 'New',
                'lvr' => '>110%-130%',
                'rate' => 1.23,
            ],
            [
                'loan_type' => LoanType::Commercial,
                'broker_type' => null,
                'credit_score' => '650-749',
                'age' => 'New',
                'lvr' => '>90%-110%',
                'rate' => 4.56,
            ],
        ]);

        $baseRates = AutopayBaseRate::mortgageBroker()->get();
        expect($baseRates)->tohaveCount(1);
        expect($baseRates->first())
            ->id->toBe($mortagageBrokers->id)
            ->rate->toBe('7.35');
    });
});
