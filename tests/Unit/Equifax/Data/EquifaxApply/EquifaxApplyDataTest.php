<?php

declare(strict_types=1);

use App\Equifax\Data\EquifaxApply\BodyData;
use App\Equifax\Data\EquifaxApply\EnquiryData;
use App\Equifax\Data\EquifaxApply\EnquiryHeaderData;
use App\Equifax\Data\EquifaxApply\EquifaxApplyData;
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

it('ensures request with file number is set correctly', function () {
    $equifaxApplyData = EquifaxApplyData::from(new FakeEquifaxApplyRequest([
        'clientReference' => '892612274473336832',
        'operatorId' => '1',
        'operatorName' => 'testing.admin',
        'fileNumber' => '168893508',
    ]))->toArray();

    expect($equifaxApplyData)
        ->toHaveKey('ved:request')
        ->{'ved:request'}
        ->toHaveKeys(['ved:enquiry-header', 'ved:enquiry-data'])
        ->not->toHaveKey('ved:individual')
        ->{'ved:request'}->{'ved:enquiry-header'}->{'ved:client-reference'}->toBe('892612274473336832')
        ->{'ved:request'}->{'ved:enquiry-data'}->toMatchArray([
            'ved:bureau-reference' => '168893508',
        ]);
});

it('ensures request without file number is set correctly', function () {
    $equifaxApplyData = EquifaxApplyData::from(new FakeEquifaxApplyRequest([
        'clientReference' => '892612274473336832',
        'operatorId' => '1',
        'operatorName' => 'testing.admin',
        'fileNumber' => null,
    ]))->toArray();

    expect($equifaxApplyData)
        ->toHaveKey('ved:request')
        ->{'ved:request'}
        ->toHaveKeys(['ved:enquiry-header', 'ved:enquiry-data'])
        ->{'ved:request'}->{'ved:enquiry-data'}
        ->not->toHaveKey('ved:bureau-reference')
        ->toHaveKeys(['ved:individual', 'ved:enquiry']);
});
