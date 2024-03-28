<?php

declare(strict_types=1);

use App\Equifax\Data\EquifaxApply\BodyData;
use App\Equifax\Data\EquifaxApply\EnquiryData;
use App\Equifax\Data\EquifaxApply\EnquiryHeaderData;
use Tests\Fakes\Equifax\FakeEquifaxApplyRequest;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-Data');

it('maps body data correctly', function (
) {
    $bodyData = BodyData::from(new FakeEquifaxApplyRequest([
        'clientReference' => '892612274473336832',
        'operatorId' => '1',
        'operatorName' => 'testing.admin',
    ]));

    expect($bodyData)
        ->toBeInstanceOf(BodyData::class)
        ->enquiryHeader->toBeInstanceOf(EnquiryHeaderData::class)
        ->enquiryData->toBeInstanceOf(EnquiryData::class);
});
