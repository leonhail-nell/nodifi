<?php

declare(strict_types=1);

use App\Equifax\Data\EquifaxApply\BodyData;
use App\Equifax\Data\EquifaxApply\EnquiryData;
use App\Equifax\Data\EquifaxApply\EnquiryHeaderData;
use App\Equifax\Data\EquifaxApply\EquifaxApplyData;
use Spatie\ArrayToXml\ArrayToXml;
use Tests\Fakes\Equifax\FakeEquifaxApplyRequest;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-Data');

it('maps equifax apply data correctly', function (
) {
    $equifaxApplyData = EquifaxApplyData::from(new FakeEquifaxApplyRequest([
        'clientReference' => '892612274473336832',
        'operatorId' => '1',
        'operatorName' => 'testing.admin',
    ]));

    expect($equifaxApplyData->toArray())
        ->toMatchSnapshot()

        ->and($equifaxApplyData)
        ->toBeInstanceOf(EquifaxApplyData::class)
        ->and($equifaxApplyData->request)
        ->toBeInstanceOf(BodyData::class)
        ->enquiryHeader->toBeInstanceOf(EnquiryHeaderData::class)
        ->enquiryData->toBeInstanceOf(EnquiryData::class);
});

it('matches request xml body of equifax apply', function (
) {
    $equifaxApplyData = EquifaxApplyData::from(new FakeEquifaxApplyRequest([
        'clientReference' => '892612274473336832',
        'operatorId' => '1',
        'operatorName' => 'testing.admin',
    ]));

    expect(
        (new ArrayToXml($equifaxApplyData->toArray()))
            ->prettify()
            ->toXml()
    )->toMatchSnapshot();
});
