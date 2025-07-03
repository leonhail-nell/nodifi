<?php

declare(strict_types=1);

namespace Tests\Unit\Data\Quotes;

use App\Data\Quotes\ResultData;
use Tests\TestCase;

uses(TestCase::class);

it('serialises a result', function (callable $quoteResultArray) {
    $result = ResultData::fromQuoteResultArray(
        'lender-algorithm-slug',
        'lender-slug',
        0,
        $quoteResultArray()
    );

    expect($result)->toBeInstanceOf(ResultData::class);
    expect($result)->toMatchSnapshot();
})->with('quoteResultArrayProvider');

it('minuses other fees off the total bank fees', function () {
    $result = ResultData::fromQuoteResultArray(
        'lender-algorithm-slug',
        'lender-slug',
        0,
        [
            'name' => 'ANZ Edge',
            'logo-class' => 'lender-logo-anz',
            'supporting-docs' => [
                0 => 'Privacy Consent',
                1 => 'ID & Medicare Card',
            ],
            'quotable' => 'Yes',
            'actual-payment' => [
                'base-rate' => 8.85,
                'customer-rate' => 10.38,
                'term-in-months' => '60',
                'monthly-payment' => 1079.9589037909,
                'commission-inc-gst' => 1939.6685,
                'bank-fees' => 381,
                'broker-fee' => 182.734,
                'naf' => 50381,
                'balloon' => 2349.7856,
                'account-fee' => 123.456,
                'risk-fee' => 464.23,
                'ppsr-fee' => 6,
                'comparison-rate' => 10.38,
            ],
            'base-rate-payment' => [
                'base-rate' => 8.85,
                'customer-rate' => 8.85,
                'term-in-months' => '60',
                'monthly-payment' => 1042.1627860299,
                'commission-inc-gst' => 0,
                'bank-fees' => 381,
                'broker-fee' => 0,
                'naf' => 50381,
                'balloon' => null,
                'account-fee' => 0,
                'comparison-rate' => 8.85,
            ],
            'max-rate-payment' => [
                'base-rate' => 8.85,
                'customer-rate' => 10.38,
                'term-in-months' => '60',
                'monthly-payment' => 1079.9589037909,
                'commission-inc-gst' => 1939.6685,
                'bank-fees' => 381,
                'broker-fee' => 0,
                'naf' => 50381,
                'balloon' => null,
                'account-fee' => 0,
                'comparison-rate' => 10.38,
            ],
            'variables' => [
                'ppsr' => 6,
                'monthly-account-fee' => 19.2374,
                'setup-risk-fee' => 10,
            ],
            'model' => [],
        ]
    );

    expect($result)
        ->toBeInstanceOf(ResultData::class)
        ->bankSetupFee->toFloat()->toBe(365.00); // 381 (bank-fees - ppsr - risk)
});

dataset('quoteResultArrayProvider', function () {
    yield 'happy data' => [
        fn () => [
            'name' => 'ANZ Edge',
            'logo-class' => 'lender-logo-anz',
            'supporting-docs' => [
                0 => 'Privacy Consent',
                1 => 'ID & Medicare Card',
            ],
            'quotable' => 'Yes',
            'actual-payment' => [
                'base-rate' => 8.85,
                'customer-rate' => 10.38,
                'term-in-months' => '60',
                'monthly-payment' => 1079.9589037909,
                'commission-inc-gst' => 1939.6685,
                'bank-fees' => 762,
                'broker-fee' => 182.734,
                'naf' => 50381,
                'balloon' => 2349.7856,
                'account-fee' => 123.456,
                'risk-fee' => 464.23,
                'ppsr-fee' => 6,
                'comparison-rate' => 10.38,
            ],
            'base-rate-payment' => [
                'base-rate' => 8.85,
                'customer-rate' => 8.85,
                'term-in-months' => '60',
                'monthly-payment' => 1042.1627860299,
                'commission-inc-gst' => 0,
                'bank-fees' => 381,
                'broker-fee' => 0,
                'naf' => 50381,
                'balloon' => null,
                'account-fee' => 0,
                'comparison-rate' => 8.85,
            ],
            'max-rate-payment' => [
                'base-rate' => 8.85,
                'customer-rate' => 10.38,
                'term-in-months' => '60',
                'monthly-payment' => 1079.9589037909,
                'commission-inc-gst' => 1939.6685,
                'bank-fees' => 381,
                'broker-fee' => 0,
                'naf' => 50381,
                'balloon' => null,
                'account-fee' => 0,
                'comparison-rate' => 10.38,
            ],
            'variables' => [
                'ppsr' => 6,
                'monthly-account-fee' => 19.2374,
                'setup-risk-fee' => 375,
            ],
            'model' => [],
        ],
    ];

    yield 'with lots of nulls' => [
        fn () => [
            'name' => 'ANZ Edge',
            'logo-class' => 'lender-logo-anz',
            'supporting-docs' => [],
            'quotable' => 'Yes',
            'actual-payment' => [
                'base-rate' => null,
                'customer-rate' => null,
                'term-in-months' => null,
                'monthly-payment' => null,
                'commission-inc-gst' => null,
                'bank-fees' => null,
                'broker-fee' => null,
                'naf' => null,
                'balloon' => null,
                'account-fee' => null,
                'risk-fee' => null,
                'ppsr-fee' => null,
                'comparison-rate' => null,
            ],
            'base-rate-payment' => [
                'base-rate' => null,
                'customer-rate' => null,
                'term-in-months' => null,
                'monthly-payment' => null,
                'commission-inc-gst' => null,
                'bank-fees' => null,
                'broker-fee' => null,
                'naf' => null,
                'balloon' => null,
                'account-fee' => null,
                'comparison-rate' => null,
            ],
            'max-rate-payment' => [
                'base-rate' => null,
                'customer-rate' => null,
                'term-in-months' => null,
                'monthly-payment' => null,
                'commission-inc-gst' => null,
                'bank-fees' => null,
                'broker-fee' => null,
                'naf' => null,
                'balloon' => null,
                'account-fee' => null,
                'comparison-rate' => null,
            ],
            'variables' => [
                'ppsr' => null,
                'monthly-account-fee' => null,
                'setup-risk-fee' => null,
            ],
            'model' => [],
        ],
    ];

    yield 'with everything missing' => [
        fn () => [
            'name' => 'ANZ Edge',
            'logo-class' => 'lender-logo-anz',
            'supporting-docs' => [],
            'actual-payment' => [],
            'base-rate-payment' => [],
            'max-rate-payment' => [],
            'variables' => [],
            'model' => [],
        ],
    ];

    yield 'with an empty response' => [
        fn () => [],
    ];
});
