<?php

declare(strict_types=1);

use App\Equifax\Data\Enquiry\CommercialEnquiryData;
use App\Equifax\Data\Enquiry\ConsumerEnquiryData;
use App\Equifax\Data\EquifaxApply\BureauReferenceData;
use App\Equifax\Enums\CommercialAccountTypeCode;
use App\Equifax\Enums\FormRequest\PermissionType;
use Tests\Fakes\Equifax\FakeEquifaxApplyRequest;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-Data');

it('maps bureau reference data correctly', function (
) {
    $dto = BureauReferenceData::from(new FakeEquifaxApplyRequest([
        'clientReference' => '892612274473336832',
        'operatorId' => '1',
        'operatorName' => 'testing.admin',
        'fileNumber' => '203220818',
    ]));

    expect($dto)
        ->toBeInstanceOf(BureauReferenceData::class)
        ->bureauReference->toBe('203220818')
        ->enquiry->toBeInstanceOf(ConsumerEnquiryData::class);
});

it('maps null file number', function (?string $fileNumber) {
    expect($dto = BureauReferenceData::from(new FakeEquifaxApplyRequest([
        'fileNumber' => $fileNumber,
    ]))->toArray())
        ->and($dto['ved:bureau-reference'])
        ->toBeNull();
})->with([
    'Null input' => [null],
    'Empty input' => [''],
    'Only whitespace' => [' '],
]);

it('maps bureau reference data for commercial apply', function (
) {
    $dto = BureauReferenceData::from(new FakeEquifaxApplyRequest([
        'clientReference' => '892612274473336832',
        'operatorId' => '1',
        'fileNumber' => '12345',
        'permissionType' => PermissionType::Commercial->value,
        'accountTypeCode' => CommercialAccountTypeCode::BillOfSale->value,
    ]));

    expect($dto)
        ->toBeInstanceOf(BureauReferenceData::class)
        ->bureauReference->toBe('12345')
        ->enquiry->toBeInstanceOf(CommercialEnquiryData::class);
});
