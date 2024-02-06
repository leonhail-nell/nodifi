<?php

declare(strict_types=1);

use App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\PrimaryApplicant\AbnContinuity;
use App\Lenders\Integrations\Pepper\Enum\Commercial\IndustryType;
use App\Models\Application\Business;
use App\Models\Application\Income;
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
    expect($continuity->industry)->toBe(IndustryType::FinancialAndInsuranceServices);
    expect($continuity->toArray())->toMatchSnapshot();
});

it('maps abn continuity from income', function () {
    $continuity = AbnContinuity::fromIncome(
        Income::factory()->make([
            'abn' => '89105230019',
            'nature_of_business' => 'Financial aggregation services',
            'lender' => [
                'pepper' => [
                    'industry' => IndustryType::FinancialAndInsuranceServices->value,
                ],
            ],
        ])
    );

    expect($continuity->abn)->toBe('89105230019');
    expect($continuity->acn)->toBeNull();
    expect($continuity->mainBusinessActivity)->toBe('Financial aggregation services');
    expect($continuity->industry)->toBe(IndustryType::FinancialAndInsuranceServices);
    expect($continuity->toArray())->toMatchSnapshot();
});

it('correctly maps industry enum', function (
    IndustryType $industry,
    string $expected
) {
    $continuity = AbnContinuity::fromIncome(
        Income::factory()->make([
            'abn' => '89105230019',
            'nature_of_business' => 'Financial aggregation services',
            'lender' => [
                'pepper' => [
                    'industry' => $industry->value,
                ],
            ],
        ])
    );

    expect($continuity->industry->value)->toBe($expected);

})->with('industryProvider');

dataset('industryProvider', function () {
    yield 'ACCOMMODATION AND FOOD SERVICES' => [
        IndustryType::AccommodationAndFoodServices,
        'ACCOMMODATION AND FOOD SERVICES',
    ];

    yield 'ADMINISTRATIVE AND SUPPORT SERVICES' => [
        IndustryType::AdministrativeAndSupportServices,
        'ADMINISTRATIVE AND SUPPORT SERVICES',
    ];

    yield 'AGRICULTURE FORESTRY AND FISHING' => [
        IndustryType::AgricultureForestryAndFishing,
        'AGRICULTURE, FORESTRY AND FISHING',
    ];

    yield 'ARTS AND RECREATION SERVICES' => [
        IndustryType::ArtsAndRecreationServices,
        'ARTS AND RECREATION SERVICES',
    ];

    yield 'CONSTRUCTION' => [
        IndustryType::Construction,
        'CONSTRUCTION',
    ];

    yield 'EDUCATION AND TRAINING' => [
        IndustryType::EducationAndTraining,
        'EDUCATION AND TRAINING',
    ];

    yield 'ELECTRICITY GAS WATER AND WASTE SERVICES' => [
        IndustryType::ElectricityGasWaterAndWasteServices,
        'ELECTRICITY, GAS, WATER AND WASTE SERVICES',
    ];

    yield 'FINANCIAL AND INSURANCE SERVICES' => [
        IndustryType::FinancialAndInsuranceServices,
        'FINANCIAL AND INSURANCE SERVICES',
    ];

    yield 'HEALTH CARE AND SOCIAL ASSISTANCE' => [
        IndustryType::HealthCareAndSocialAssistance,
        'HEALTH CARE AND SOCIAL ASSISTANCE',
    ];

    yield 'INFORMATION MEDIA AND TELECOMMUNICATIONS' => [
        IndustryType::InformationMediaAndTelecommunications,
        'INFORMATION MEDIA AND TELECOMMUNICATIONS',
    ];

    yield 'MANUFACTURING' => [
        IndustryType::Manufacturing,
        'MANUFACTURING',
    ];

    yield 'MINING' => [
        IndustryType::Mining,
        'MINING',
    ];

    yield 'OTHER SERVICES' => [
        IndustryType::OtherServices,
        'OTHER SERVICES',
    ];

    yield 'PROFESSIONAL, SCIENTIFIC AND TECHNICAL SERVICES' => [
        IndustryType::ProfessionalScientificAndTechnicalServices,
        'PROFESSIONAL, SCIENTIFIC AND TECHNICAL SERVICES',
    ];

    yield 'PUBLIC ADMINISTRATION AND SAFETY' => [
        IndustryType::PublicAdministrationAndSafety,
        'PUBLIC ADMINISTRATION AND SAFETY',
    ];

    yield 'RENTAL HIRING AND REAL ESTATE SERVICES' => [
        IndustryType::RentalHiringAndRealEstateServices,
        'RENTAL HIRING AND REAL ESTATE SERVICES',
    ];

    yield 'RETAIL TRADE' => [
        IndustryType::RetailTrade,
        'RETAIL TRADE',
    ];

    yield 'TRANSPORT, POSTAL AND WAREHOUSING' => [
        IndustryType::TransportPostalAndWarehousing,
        'TRANSPORT, POSTAL AND WAREHOUSING',
    ];

    yield 'WHOLESALE TRADE' => [
        IndustryType::WholesaleTrade,
        'WHOLESALE TRADE',
    ];
});
