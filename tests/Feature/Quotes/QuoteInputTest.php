<?php

declare(strict_types=1);

use App\Enums\YesNo;
use App\Quotes\Data\Input;
use Tests\TestCase;

uses(TestCase::class)->group('Quotes');

describe(Input::class, function () {
    it('accepts date of birth in Y-m-d format', function () {
        expect(Input::fromArray([
            'date_of_birth' => '1970-01-01',
        ]))->dateOfBirth->toDateString()->toBe('1970-01-01');
    });

    it('accepts date of birth in d/m/Y format', function () {
        expect(Input::fromArray([
            'date_of_birth' => '01/01/1970',
        ]))->dateOfBirth->toDateString()->toBe('1970-01-01');
    });

    it('handles unexpected date of birth format', function () {
        expect(Input::fromArray([
            'date_of_birth' => 'spaghetti',
        ]))->dateOfBirth->toBeNull();
    });

    it('handles blank date of birth', function () {
        expect(Input::fromArray([
            'date_of_birth' => '',
        ]))->dateOfBirth->toBeNull();
    });

    it('handles credit score', function (
        mixed $creditScore,
        int $expectedCreditScore,
    ) {
        expect(Input::fromArray([
            'credit_score_range' => $creditScore,
        ]))->creditScoreRange->toBe($expectedCreditScore);
    })->with([
        'Has credit score' => [800, 800],
        'Valid string value' => ['123', 123],
        'Zero value' => [0, 0],
        'Null value' => [null, 0],
        'Empty string value' => ['', 0],
    ]);

    it('calculates abn registered term when date is provided', function () {
        test()->travelTo('2025-05-19');

        expect(Input::fromArray([
            'abn_registered_term' => '01/07/2020',
        ]))->abnRegisteredTerm->toBe(4.882191780821918);
    });

    it('uses abn registered term if provided', function () {
        test()->travelTo('2025-05-19');

        expect(Input::fromArray([
            'abn_registered_term' => 4.019283746,
        ]))->abnRegisteredTerm->toBe(4.019283746);
    });

    it('calculates gst registered term when date is provided', function () {
        test()->travelTo('2025-05-19');

        expect(Input::fromArray([
            'gst_registered_term' => '01/07/2020',
        ]))->gstRegisteredTerm->toBe(4.882191780821918);
    });

    it('uses gst registered term if provided', function () {
        test()->travelTo('2025-05-19');

        expect(Input::fromArray([
            'gst_registered_term' => 4.019283746,
        ]))->gstRegisteredTerm->toBe(4.019283746);
    });

    it('identifies client age', function () {
        test()->travelTo('2025-05-14');

        expect(Input::fromArray([
            'date_of_birth' => '1995-05-14',
        ]))->applicantAge()->toBe(30);
    });

    it('uses explicit applicant age when set', function () {
        test()->travelTo('2025-05-14');

        expect(Input::fromArray([
            'client_age' => 35,
        ]))->applicantAge()->toBe(35);
    });

    it('identifies a property owner implicitly from residential status', function (
        string $residentialStatus,
        bool $expected,
    ) {
        expect(Input::fromArray([
            'residential_status' => $residentialStatus,
        ]))->isPropertyOwner()->toBe($expected);
    })->with([
        'Mortgage' => ['Mortgage - Owner Occupied', true],
        'Outright ownership' => ['Own Outright', true],
        'Renter' => ['Renter - Agent', false],
        'No input' => ['', false],
    ]);

    it('identifies a property owner explicitly', function (
        string $propertyOwner,
        bool $expected,
    ) {
        expect(Input::fromArray([
            'property_owner' => $propertyOwner,
        ]))->isPropertyOwner()->toBe($expected);
    })->with([
        'Yes' => [YesNo::Yes->value, true],
        'No' => [YesNo::No->value, false],
        'No input' => ['', false],
    ]);

    it('identifies a renter', function (string $residentialStatus, bool $expected) {
        expect(Input::fromArray([
            'residential_status' => $residentialStatus,
        ]))->isRenter()->toBe($expected);
    })->with([
        'Agent' => ['Renter - Agent', true],
        'Private' => ['Renter - Private', true],
        'Mortgage' => ['Mortgage - Owner Occupied', false],
        'No input' => ['', false],
    ]);

    it('identifies input for an asset broker', function (string|bool|null $assetBroker, bool $expected) {
        expect(Input::fromArray([
            'asset_broker' => $assetBroker,
        ]))->isAssetBroker()->toBe($expected);
    })->with([
        'Yes' => ['Yes', true],
        'No' => ['No', false],
        'No input' => ['', false],
        'Null' => [null, false],
    ]);

    it('identifies if its living with others', function (string $residentialStatus, bool $expected) {
        expect(Input::fromArray([
            'residential_status' => $residentialStatus,
        ]))->isLivingWithOthers()->toBe($expected);
    })->with([
        'Boarder' => ['Boarder', true],
        'Living With Parents' => ['Living With Parents', true],
        'Mortgage' => ['Mortgage - Owner Occupied', false],
        'No input' => ['', false],
    ]);
});
