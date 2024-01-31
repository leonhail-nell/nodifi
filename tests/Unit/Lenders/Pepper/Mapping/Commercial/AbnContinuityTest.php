<?php

declare(strict_types=1);

use App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\PrimaryApplicant\AbnContinuity;
use App\Lenders\Integrations\Pepper\Enum\IndustryType;
use App\Models\Application\Business;
use App\Models\Application\Income;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Lenders', 'Lenders-Mapping', 'Lenders-Submission', 'Lenders-Pepper', 'Lenders-Pepper-Mapping');

it('maps abn continuity from business', function () {
    $continuity = AbnContinuity::fromBusiness(
        Business::factory()->lmgaf()->make()
    );

    expect($continuity->abn)->toBe('89105230019');
    expect($continuity->acn)->toBe('105230019');
    expect($continuity->mainBusinessActivity)->toBe('Financial aggregation services');

    EnumAssertions::assertSameEnum(IndustryType::financialAndInsuranceServices(), $continuity->industry);

    expect($continuity->toArray())->toMatchSnapshot();
});

it('maps abn continuity from income', function () {
    $continuity = AbnContinuity::fromIncome(
        Income::factory()->make([
            'abn' => '89105230019',
            'nature_of_business' => 'Financial aggregation services',
            'lender' => [
                'pepper' => [
                    'industry' => (string) IndustryType::financialAndInsuranceServices(),
                ],
            ],
        ])
    );

    expect($continuity->abn)->toBe('89105230019');
    expect($continuity->acn)->toBeNull();
    expect($continuity->mainBusinessActivity)->toBe('Financial aggregation services');

    EnumAssertions::assertSameEnum(IndustryType::financialAndInsuranceServices(), $continuity->industry);

    expect($continuity->toArray())->toMatchSnapshot();
});

it('correctly maps industry enum', function (
    callable $industry,
    string $expected
) {
    $continuity = AbnContinuity::fromIncome(
        Income::factory()->make([
            'abn' => '89105230019',
            'nature_of_business' => 'Financial aggregation services',
            'lender' => [
                'pepper' => [
                    'industry' => $industry(),
                ],
            ],
        ])
    );

    expect((string) $continuity->industry)->toBe($expected);

})->with('industryProvider');

dataset('industryProvider', function () {
    yield 'ACCOMMODATION AND FOOD SERVICES' => [
        fn () => IndustryType::accommodationAndFoodServices(),
        'ACCOMMODATION AND FOOD SERVICES',
    ];

    yield 'ADMINISTRATIVE AND SUPPORT SERVICES' => [
        fn () => IndustryType::administrativeAndSupportServices(),
        'ADMINISTRATIVE AND SUPPORT SERVICES',
    ];

    yield 'AGRICULTURE FORESTRY AND FISHING' => [
        fn () => IndustryType::agricultureForestryAndFishing(),
        'AGRICULTURE FORESTRY AND FISHING',
    ];

    yield 'ARTS AND RECREATION SERVICES' => [
        fn () => IndustryType::artsAndRecreationServices(),
        'ARTS AND RECREATION SERVICES',
    ];

    yield 'CONSTRUCTION' => [
        fn () => IndustryType::construction(),
        'CONSTRUCTION',
    ];

    yield 'EDUCATION AND TRAINING' => [
        fn () => IndustryType::educationAndTraining(),
        'EDUCATION AND TRAINING',
    ];

    yield 'ELECTRICITY GAS WATER AND WASTE SERVICES' => [
        fn () => IndustryType::electricityGasWaterAndWasteServices(),
        'ELECTRICITY GAS WATER AND WASTE SERVICES',
    ];

    yield 'FINANCIAL AND INSURANCE SERVICES' => [
        fn () => IndustryType::financialAndInsuranceServices(),
        'FINANCIAL AND INSURANCE SERVICES',
    ];

    yield 'HEALTH CARE AND SOCIAL ASSISTANCE' => [
        fn () => IndustryType::healthCareAndSocialAssistance(),
        'HEALTH CARE AND SOCIAL ASSISTANCE',
    ];

    yield 'INFORMATION MEDIA AND TELECOMMUNICATIONS' => [
        fn () => IndustryType::informationMediaAndTelecommunications(),
        'INFORMATION MEDIA AND TELECOMMUNICATIONS',
    ];

    yield 'MANUFACTURING' => [
        fn () => IndustryType::manufacturing(),
        'MANUFACTURING',
    ];

    yield 'MINING' => [
        fn () => IndustryType::mining(),
        'MINING',
    ];

    yield 'OTHER SERVICES' => [
        fn () => IndustryType::otherServices(),
        'OTHER SERVICES',
    ];

    yield 'PROFESSIONAL, SCIENTIFIC AND TECHNICAL SERVICES' => [
        fn () => IndustryType::professionalScientificAndTechnicalServices(),
        'PROFESSIONAL, SCIENTIFIC AND TECHNICAL SERVICES',
    ];

    yield 'PUBLIC ADMINISTRATION AND SAFETY' => [
        fn () => IndustryType::publicAdministrationAndSafety(),
        'PUBLIC ADMINISTRATION AND SAFETY',
    ];

    yield 'RENTAL HIRING AND REAL ESTATE SERVICES' => [
        fn () => IndustryType::rentalHiringAndRealEstateServices(),
        'RENTAL HIRING AND REAL ESTATE SERVICES',
    ];

    yield 'RETAIL TRADE' => [
        fn () => IndustryType::retailTrade(),
        'RETAIL TRADE',
    ];

    yield 'TRANSPORT, POSTAL AND WAREHOUSING' => [
        fn () => IndustryType::transportPostalAndWarehousing(),
        'TRANSPORT, POSTAL AND WAREHOUSING',
    ];

    yield 'WHOLESALE TRADE' => [
        fn () => IndustryType::wholesaleTrade(),
        'WHOLESALE TRADE',
    ];
});
