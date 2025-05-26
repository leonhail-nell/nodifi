<?php

declare(strict_types=1);

use App\Nodifi\Enum\Values\SaleType;
use App\Quotes\Data\Input;
use App\Quotes\Institutions\AutopayCommercial\Calculations;
use App\Quotes\Institutions\AutopayCommercial\KnockOuts;
use Tests\Concerns\HasPayloads;
use Tests\QuoteTestCase;

uses(
    QuoteTestCase::class,
    HasPayloads::class,
)->group('Quotes');

beforeEach(function () {
    test()->travelTo('2025-05-23');
});

describe(Calculations::class, function () {
    it('correctly includes a non property owner in the rate loadings', function (
        string $propertyOwner,
        float $expected,
    ) {
        $autopay = new Calculations(Input::fromArray([
            'property_owner' => $propertyOwner,
        ]));
        expect($autopay->rateLoadings())->toBe($expected);
    })->with([
        'Non property owner' => ['No', 1.5],
        'A property owner' => ['Yes', 0.0],
        'No inputs' => ['', 1.5],
    ]);

    it('correctly determines requirements for self declaration', function (array $input, bool $expected) {
        expect(new Calculations(Input::fromArray($input)))->isSelfDeclaration()->toBe($expected);
    })->with([
        'Explicit property owner, no credit score' => [
            [
                'property_owner' => 'Yes',
                'abn_registered_term' => '2023-05-22',
            ],
            true,
        ],
        'Mortgage, no credit score' => [
            [
                'property_owner' => '',
                'residential_status' => 'Mortgage - Owner Occupied',
                'abn_registered_term' => '2023-05-22',
            ],
            true,
        ],
        'Own Outright, no credit score' => [
            [
                'property_owner' => '',
                'residential_status' => 'Own Outright',
                'abn_registered_term' => '2023-05-22',
            ],
            true,
        ],
        'Explicit property owner, low credit score' => [
            [
                'property_owner' => 'Yes',
                'abn_registered_term' => '2023-05-22',
                'has_credit_score' => true,
                'credit_score_range' => 600,
            ],
            false,
        ],
        'Explicit property owner, insufficient abn term' => [
            [
                'property_owner' => 'Yes',
                'abn_registered_term' => '2024-05-22',
            ],
            false,
        ],
        'Mortgage, insufficient abn term' => [
            [
                'property_owner' => '',
                'residential_status' => 'Mortgage - Owner Occupied',
                'abn_registered_term' => '2024-05-22',
            ],
            false,
        ],
        'Own Outright, insufficient abn term' => [
            [
                'property_owner' => '',
                'residential_status' => 'Own Outright',
                'abn_registered_term' => '2024-05-22',
            ],
            false,
        ],
        'Explicit property owner, low credit score' => [
            [
                'property_owner' => 'Yes',
                'abn_registered_term' => '2023-05-22',
                'has_credit_score' => true,
                'credit_score_range' => 600,
            ],
            false,
        ],
        'Mortgage, low credit score' => [
            [
                'property_owner' => '',
                'residential_status' => 'Mortgage - Owner Occupied',
                'abn_registered_term' => '2023-05-22',
                'has_credit_score' => true,
                'credit_score_range' => 600,
            ],
            false,
        ],
        'Own Outright, low credit score' => [
            [
                'property_owner' => '',
                'residential_status' => 'Own Outright',
                'abn_registered_term' => '2023-05-22',
                'has_credit_score' => true,
                'credit_score_range' => 600,
            ],
            false,
        ],
        'Renter, no credit score' => [
            [
                'property_owner' => '',
                'residential_status' => 'Renter - Agent',
                'abn_registered_term' => '2022-05-22',
            ],
            false,
        ],
    ]);
});

describe(KnockOuts::class, function () {
    it('correctly assesses sale type', function (string $saleType, string $expected) {
        $knockouts = new KnockOuts();
        $knockouts->assessSaleType(SaleType::tryFrom($saleType));

        expect($knockouts->summary())->{'saleType'}->toBe($expected);
    })->with([
        'Dealer' => ['Dealer', 'Pass'],
        'Refinance' => ['Refinance', 'Pass'],
        'Private Sale' => ['Private Sale', 'Fail'],
        'No input' => ['', 'Fail'],
    ]);
});
