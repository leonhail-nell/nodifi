<?php

declare(strict_types=1);

use App\Equifax\Data\EquifaxApply\EnquiryHeaderData;
use App\Equifax\Enums\ConsentAndReport;
use App\Equifax\Enums\DataLevel;
use App\Equifax\Enums\EquifaxApplyScorecardId;
use App\Equifax\Enums\FormRequest\PermissionType;
use App\Equifax\Enums\PermissionTypeCode;
use Tests\Fakes\Equifax\FakeEquifaxApplyRequest;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-Data');

it('maps enquiry header data correctly', function () {
    $enquiryHeaderData = EnquiryHeaderData::from(new FakeEquifaxApplyRequest([
        'clientReference' => '892612274473336832',
        'operatorId' => '1',
    ]));
    expect($enquiryHeaderData)
        ->clientReference->toBe('892612274473336832')
        ->operatorId->toBe('1')
        ->permissionTypeCode->toBe(PermissionTypeCode::Consumer)
        ->productDataLevelCode->toBe(DataLevel::Comprehensive)
        ->requestedScores->scorecardId->toMatchArray([
            EquifaxApplyScorecardId::ConsumerComprehensive->value,
        ]);
});

it('ensures the position of the array so equifax will not throw an error', function () {
    $enquiryHeaderData = EnquiryHeaderData::from(new FakeEquifaxApplyRequest([
        'clientReference' => '892612274473336832',
        'operatorId' => '1',
    ]))->toArray();

    expect(array_key_first($enquiryHeaderData))->toBe('ved:client-reference');
    expect(array_key_last($enquiryHeaderData))->toBe('ved:requested-scores');
});

it('maps enquiry header data of commercial apply', function () {
    $enquiryHeaderData = EnquiryHeaderData::from(new FakeEquifaxApplyRequest([
        'clientReference' => '892612274473336832',
        'operatorId' => '1',
        'scorecardId' => null,
        'consentAndReport' => [
            ConsentAndReport::Default->value,
            ConsentAndReport::CommercialConsumer->value,
        ],
        'permissionType' => PermissionType::Commercial->value,
    ]));
    expect($enquiryHeaderData)
        ->clientReference->toBe('892612274473336832')
        ->operatorId->toBe('1')
        ->permissionTypeCode->toBe(PermissionTypeCode::CommercialConsumer)
        ->productDataLevelCode->toBe(DataLevel::Comprehensive)
        ->requestedScores->scorecardId->toMatchArray([
            EquifaxApplyScorecardId::CommercialConsumerNegative->value,
            EquifaxApplyScorecardId::CommercialConsumerVeda->value,
            EquifaxApplyScorecardId::CommercialConsumerComprehensive->value,
        ]);
});
