<?php

declare(strict_types=1);

use App\Equifax\Data\EquifaxApply\BureauReferenceData;
use App\Equifax\Data\EquifaxApply\ConsumerEnquiryData;
use App\Equifax\Data\EquifaxApply\EnquiryHeaderData;
use App\Equifax\Data\EquifaxApply\FileBodyData;
use Tests\Fakes\Equifax\FakeEquifaxApplyRequest;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-Data');

it('maps body data with file correctly', function (
) {
    $bodyData = FileBodyData::from(new FakeEquifaxApplyRequest([
        'clientReference' => '892612274473336832',
        'operatorId' => '1',
        'operatorName' => 'testing.admin',
        'fileNumber' => '203220818',
    ]));

    expect($bodyData)
        ->toBeInstanceOf(FileBodyData::class)
        ->enquiryHeader->toBeInstanceOf(EnquiryHeaderData::class)
        ->and($bodyData->enquiryData)
        ->toBeInstanceOf(BureauReferenceData::class)
        ->bureauReference->toBe('203220818')
        ->enquiry->toBeInstanceOf(ConsumerEnquiryData::class);
});
