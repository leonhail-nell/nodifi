<?php

declare(strict_types=1);

use App\Equifax\Data\EquifaxApply\EnquiryData;
use App\Equifax\Data\EquifaxApply\EnquiryHeaderData;
use App\Equifax\Data\EquifaxApply\NoFileBodyData;
use Tests\Fakes\Equifax\FakeEquifaxApplyRequest;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-Data');

it('maps body data without file correctly', function (
) {
    $bodyData = NoFileBodyData::from(new FakeEquifaxApplyRequest([
        'clientReference' => '892612274473336832',
        'operatorId' => '1',
        'operatorName' => 'testing.admin',
        'fileNumber' => null,
    ]));

    expect($bodyData)
        ->toBeInstanceOf(NoFileBodyData::class)
        ->enquiryHeader->toBeInstanceOf(EnquiryHeaderData::class)
        ->enquiryData->toBeInstanceOf(EnquiryData::class);
});
