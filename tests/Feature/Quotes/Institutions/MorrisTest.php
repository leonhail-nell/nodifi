<?php

declare(strict_types=1);

use App\Quotes\Data\Input;
use App\Quotes\Institutions\Morris\Calculations;
use App\Quotes\Institutions\Morris\KnockOuts;
use Tests\Concerns\HasPayloads;
use Tests\QuoteTestCase;

uses(
    QuoteTestCase::class,
    HasPayloads::class
)->group('Quotes');

beforeEach(function () {
    test()->travelTo('2025-07-31');
});

describe(KnockOuts::class, function () {
    it('correctly assess loan size knockout', function (
        float $amountRequired,
        string $expected,
    ) {
        $morris = new KnockOuts(Input::fromArray([
            'amount_required' => $amountRequired,
        ]), []);

        $morris->assessLoanAmount();

        expect($morris->summary())->{'loan_amount'}->toBe($expected);
    })->with([
        'Exactly 5k' => [5_000.0, 'Pass'],
        'More than 5k' => [7_000.0, 'Pass'],
        'Less than 200k' => [170_000.0, 'Pass'],
        'Exactly 200k' => [200_000.0, 'Pass'],
        'Less than 5k' => [4_000.0, 'Fail'],
        'Negative inputs' => [-50_0000, 'Fail'],
        'Extremely large inputs' => [9_999_999, 'Fail'],
        'No inputs' => [0.0, 'Fail'],
    ]);
});

describe(Calculations::class, function () {
    it('correctly identifies premium product based on loan amount', function (
        float $amountRequired,
        ?string $expected,
    ) {
        $morris = new Calculations(Input::fromArray([
            'amount_required' => $amountRequired,
            'gst_registered_term' => 2,
            'property_owner' => 'Yes',
            'business_income_verification_method' => 'Full Documentation',
        ]), []);

        expect($morris->getProductTable())->{1}->toBe($expected);
    })->with([
        'More than 100k' => [140_000.0, 'Premium'],
        'Less than 150k' => [149_999.0, 'Premium'],
        'Exactly 150k' => [150_000.0, 'Streamline'],
        'Negative inputs' => [-50_0000, 'Primary'],
        'Extremely large inputs' => [9_999_999, 'Streamline'],
        'No inputs' => [0.0, 'Primary'],
    ]);

    it('correctly identifies premium plus product based on loan amount', function (
        float $amountRequired,
        ?string $expected,
    ) {
        $morris = new Calculations(Input::fromArray([
            'amount_required' => $amountRequired,
            'abn_registered_term' => 2,
            'gst_registered_term' => 2,
            'property_owner' => 'Yes',
            'business_income_verification_method' => 'Full Documentation',
        ]), []);

        expect($morris->getProductTable())->{1}->toBe($expected);
    })->with([
        'More than 200k' => [250_000.0, 'Premium Plus'],
        'Exactly 200k' => [200_000.0, 'Streamline'],
        'Negative inputs' => [-50_0000, 'Streamline'],
        'Extremely large inputs' => [9_999_999, 'Premium Plus'],
        'No inputs' => [0.0, 'Streamline'],
    ]);
});
