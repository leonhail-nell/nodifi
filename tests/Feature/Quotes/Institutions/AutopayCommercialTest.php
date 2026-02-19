<?php

declare(strict_types=1);

use App\Quotes\Data\Input;
use App\Quotes\Institutions\AutopayCommercial\Calculations;
use App\Quotes\Institutions\AutopayCommercial\KnockOuts;
use Tests\Concerns\HasPayloads;
use Tests\QuoteTestCase;

uses(
    QuoteTestCase::class,
    HasPayloads::class,
)->group('Quotes', 'Quotes-Autopay-Commercial');

beforeEach(function () {
    test()->travelTo('2025-05-23');
});

describe(Calculations::class, function () {
    it('includes maximum lending amount for lvr and deposit correctly', function (
        ?string $propertyOwner,
        float $amountRequired,
        float $deposit,
        float $vehiclePurchasePrice,
        float $expected,
    ) {
        $autopay = new Calculations(Input::fromArray([
            'property_owner' => $propertyOwner,
            'amount_required' => $amountRequired,
            'deposit' => $deposit,
            'vehicle_purchase_price' => $vehiclePurchasePrice,
            'retail_value' => 11_500,
        ]));
        expect($autopay->maxLendLvrAndDeposit())->toBe($expected);
    })->with([
        'Property owner' => ['Yes', 50_000, 10_000, 60_000, 150_000],
        'Retail value ratio between 90 and 5 percent' => ['No', 10_000, 0, 10_000, 150_000],
        'Deposit more than 10 percent' => ['No', 50_000, 30_000, 80_000, 150_000],
        'Deposit less than 10 percent' => ['No', 50_000, 0, 50_000, 100_000],
        'Extremely large inputs' => ['No', 999_999_999, 0, 9_999_999_999, 100_000],
        'Negative inputs' => ['No', -50_000, 0, -50_000, 100_000],
        'Empty inputs' => ['No', 0, 0, 0, 100_000],
        'Missing inputs' => [null, 50_000, 30_000, 80_000, 150_000],
    ]);

    it('includes maximum lending amount for client age correctly', function (?int $clientAge, float $expected) {
        $autopay = new Calculations(Input::fromArray([
            'client_age' => $clientAge,
        ]));
        expect($autopay->maxLendAge())->toBe($expected);
    })->with([
        'Under 22 yrs old' => [20, 20_000],
        'Under 26 yrs old' => [25, 50_000],
        'Over 26 yrs old' => [30, 150_000],
        'Extremely large inputs' => [999_999_999, 150_000],
        'Negative inputs' => [-27, 20_000],
        'Empty inputs' => [0, 20_000],
        'Missing inputs' => [null, 20_000],
    ]);

    it('includes maximum lending amount for property owner with self dec income verification correctly', function (
        ?string $propertyOwner,
        ?string $incomeVerificationMethod,
        float $expected,
    ) {
        $autopay = new Calculations(Input::fromArray([
            'property_owner' => $propertyOwner,
            'business_income_verification_method' => $incomeVerificationMethod,
        ]));
        expect($autopay->maxLendPropertyOwner())->toBe($expected);
    })->with([
        'Property owner' => ['Yes', 'Full Documentation', 150_000],
        'Non property owner but self declaration' => ['No', 'Self Declaration', 150_000],
        'Non property owner' => ['No', 'Full Documentation', 100_000],
        'Empty inputs' => ['Yes', '', 150_000],
        'Missing inputs' => [null, null, 100_000],
    ]);

    it('includes maximum lending amount for credit score with self dec income verification correctly', function (
        ?int $creditScore,
        ?string $incomeVerificationMethod,
        float $expected,
    ) {
        $autopay = new Calculations(Input::fromArray([
            'credit_score_range' => $creditScore,
            'business_income_verification_method' => $incomeVerificationMethod,
        ]));
        expect($autopay->maxLendCreditScore())->toBe($expected);
    })->with([
        'Credit score more than 550 with self dec' => [650, 'Self Declaration', 150_000],
        'Credit score less than 550 with self dec' => [500, 'Self Declaration', 100_000],
        'Credit score less than 600' => [500, 'Full Documentation', 50_000],
        'Extremely large inputs' => [999_999_999, 'Full Documentation', 150_000],
        'Negative inputs' => [-500, 'Full Documentation', 50_000],
        'Empty inputs' => [0, '', 150_000],
        'Missing inputs' => [null, null, 150_000],
    ]);

    it('includes maximum lending amount for income verification method correctly', function (
        ?int $creditScore,
        ?string $incomeVerificationMethod,
        float $expected,
    ) {
        $autopay = new Calculations(Input::fromArray([
            'credit_score_range' => $creditScore,
            'business_income_verification_method' => $incomeVerificationMethod,
        ]));
        expect($autopay->maxLendIncomeVerificationType())->toBe($expected);
    })->with([
        'Credit score more than 600 with self dec' => [650, 'Self Declaration', 150_000],
        'Credit score less than 600 with self dec' => [500, 'Self Declaration', 100_000],
        'Credit score more than 550' => [550, 'Full Documentation', 150_000],
        'Credit score less than 550' => [500, 'Full Documentation', 100_000],
        'Extremely large inputs' => [999_999_999, 'Full Documentation', 150_000],
        'Negative inputs' => [-500, 'Full Documentation', 100_000],
        'Empty inputs' => [0, '', 100_000],
        'Missing inputs' => [null, null, 100_000],
    ]);

    it('includes maximum lending amount for abn and gst correctly', function (
        ?string $incomeVerificationMethod,
        ?float $abn,
        ?float $gst,
        float $expected,
    ) {
        $autopay = new Calculations(Input::fromArray([
            'business_income_verification_method' => $incomeVerificationMethod,
            'abn_registered_term' => $abn,
            'gst_registered_term' => $gst,
        ]));
        expect($autopay->maxLendAbnGst())->toBe($expected);
    })->with([
        'Abn and gst are more than 1 self dec' => ['Self Declaration', 2.5, 2.5, 150_000],
        'Abn and gst are less than 0.25 self dec' => ['Self Declaration', 0.10, 0.10, 100_000],
        'Extremely large inputs' => ['Full Documentation', 999_999_999, 999_999_999, 150_000],
        'Negative inputs' => ['Full Documentation', -1, -1, 100_000],
        'Empty inputs' => ['Full Documentation', 0, 0, 100_000],
        'Missing inputs' => ['Full Documentation', null, null, 100_000],
    ]);

    it('includes maximum lending amount for vehicle age correctly', function (?int $vehicleYear, float $expected) {
        $autopay = new Calculations(Input::fromArray([
            'vehicle_year' => $vehicleYear,
        ]));
        expect($autopay->maxLendAgeVehicle())->toBe($expected);
    })->with([
        'Under 10 yrs vehicle age' => [2023, 150_000],
        'Over 10 yrs vehicle age' => [2010, 100_000],
        'Extremely large inputs' => [999_999_999, 150_000],
        'Negative inputs' => [-2010, 100_000],
        'Empty inputs' => [0, 150_000],
        'Missing inputs' => [null, 150_000],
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

    it('correctly includes a vendor type in the rate loadings', function (
        string $vendorType,
        float $expected,
    ) {
        $autopay = new Calculations(Input::fromArray([
            'vendor_type' => $vendorType,
        ]));

        expect($autopay->rateLoadings())->toBe($expected);
    })->with([
        'Private Sale' => ['Private Sale', 0.5],
        'Dealer' => ['Dealer', 0.0],
        'No inputs' => ['', 0.0],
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
});
